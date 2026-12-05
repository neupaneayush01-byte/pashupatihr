@include('errors.layout', [
    'heading' => 'Request Notice',
    'title' => $title ?? 'Request Could Not Be Completed',
    'message' => $message ?? 'We could not process that request cleanly. Please check your input or return to the homepage.',
])
