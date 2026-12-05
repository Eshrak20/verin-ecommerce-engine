<?php

namespace Tests\Unit;

use App\Enums\Fraud\FraudScoreType;
use App\Enums\Order\PaymentMethod;
use App\Enums\Payment\PaymentStatus;
use App\Models\AutomationSetting;
use App\Models\Order;
use App\Services\Order\OrderAutomationService;
use Mockery;
use Tests\TestCase;

class OrderAutomationServiceTest extends TestCase
{
    public function test_fraud_and_courier_modes_are_independent(): void
    {
        $service = Mockery::mock(OrderAutomationService::class)->makePartial();
        $service->shouldReceive('settings')->andReturn(new AutomationSetting([
            'mode' => 'custom',
            'fraud_mode' => 'automatic',
            'courier_mode' => 'skipped',
            'auto_fraud_check' => false,
            'auto_confirm_orders' => true,
            'auto_book_courier' => true,
        ]));

        $this->assertSame('automatic', $service->fraudCheckModeForNewOrder());
        $this->assertSame('skipped', $service->courierBookingModeForNewOrder());
        $this->assertTrue($service->shouldRunFraudCheck());
    }

    public function test_manual_overall_mode_overrides_operational_automation_modes(): void
    {
        $service = Mockery::mock(OrderAutomationService::class)->makePartial();
        $service->shouldReceive('settings')->andReturn(new AutomationSetting([
            'mode' => 'manual',
            'fraud_mode' => 'automatic',
            'courier_mode' => 'automatic',
            'auto_confirm_orders' => true,
        ]));

        $this->assertSame('manual', $service->fraudCheckModeForNewOrder());
        $this->assertSame('manual', $service->courierBookingModeForNewOrder());
        $this->assertFalse($service->shouldRunFraudCheck());
        $this->assertFalse($service->shouldAutoConfirmOrders());
    }

    public function test_threshold_holds_orders_at_the_configured_risk(): void
    {
        $service = Mockery::mock(OrderAutomationService::class)->makePartial();
        $service->shouldReceive('settings')->andReturn(new AutomationSetting([
            'fraud_mode' => 'automatic',
            'fraud_review_threshold' => 40,
        ]));

        $this->assertTrue(
            $service->requiresManualFraudReview(60, FraudScoreType::DELIVERY_SUCCESS)
        );
        $this->assertFalse(
            $service->requiresManualFraudReview(80, FraudScoreType::DELIVERY_SUCCESS)
        );
    }

    public function test_manual_payment_is_not_auto_confirmed_before_payment_review(): void
    {
        $service = Mockery::mock(OrderAutomationService::class)->makePartial();
        $service->shouldReceive('settings')->andReturn(new AutomationSetting([
            'fraud_mode' => 'automatic',
            'auto_confirm_orders' => true,
        ]));

        $order = new Order([
            'fraud_check_mode' => 'automatic',
            'payment_method' => PaymentMethod::Manual,
            'payment_status' => PaymentStatus::PENDING,
        ]);

        $this->assertFalse($service->shouldAutoConfirmAfterFraud($order));
    }
}
