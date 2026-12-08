<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
</head>
<body>
    <x-navbar />

    <h1>{{ $course->name }}</h1>

    <p><strong>Description:</strong> {{ $course->description ?? '-' }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }}</p>
    <p><strong>Fee:</strong> {{ $course->fee }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <a href="{{ route('courses.edit', $course) }}">Edit</a>
    |
    <a href="{{ route('courses.index') }}">Back to Courses</a>
</body>
</html>
