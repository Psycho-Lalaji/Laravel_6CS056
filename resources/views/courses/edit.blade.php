<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    <x-navbar />

    <h1>Edit Course</h1>

    @if ($errors->any())
        <div>
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}">
        </div>
        <br>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
        </div>
        <br>
        <div>
            <label for="duration">Duration:</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}">
        </div>
        <br>
        <div>
            <label for="fee">Fee:</label>
            <input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee', $course->fee) }}">
        </div>
        <br>
        <div>
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty">
                @foreach (['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </div>
        <br>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
                Active
            </label>
        </div>
        <br>
        <button type="submit">Update Course</button>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </form>
</body>
</html>
