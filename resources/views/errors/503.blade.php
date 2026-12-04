@include('errors.error', [
    'code' => 503,
    'title' => $title,
    'message' => $message,
    'exception' => $exception ?? null,
])
