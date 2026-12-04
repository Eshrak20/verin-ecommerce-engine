<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>
        Purchase Invoice - {{ $stockEntry->reference_no }}
    </title>

    <style>
        {!! $invoiceCss !!}
    </style>
</head>

<body>

    <div class="invoice">

        @include('invoices.partials.header.header')

        @include('invoices.partials.meta.meta')

        @include('invoices.partials.items.items')

        @include('invoices.partials.summary.summary')

        {{-- @include('invoices.partials.notes.notes') --}}

        @include('invoices.partials.signature.signature')


    </div>

    @include('invoices.partials.footer.footer')


</body>

</html>
