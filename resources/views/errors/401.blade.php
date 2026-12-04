@include('errors.error', [
    'code' => 401,
    'title' => $title,
    'message' => $message,
    'exception' => $exception ?? null,
])
