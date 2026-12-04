@include('errors.error', [
    'code' => 404,
    'title' => $title,
    'message' => $message,
    'exception' => $exception ?? null,
])
