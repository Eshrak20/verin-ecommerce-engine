@include('errors.error', [
    'errorCode' => 500,
    'title' => $title,
    'message' => $message,
    'exception' => $exception ?? null,
])
