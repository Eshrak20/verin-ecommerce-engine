@include('errors.error', [
    'code' => 419,
    'title' => $title,
    'message' => $message,
    'exception' => $exception ?? null,
])
