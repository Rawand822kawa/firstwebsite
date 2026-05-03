<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<h1>
  welcome to the edit post section mate

</h1>
<form action="{{ route('post.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
    </div>
    <div>
        <label for="body">Body:</label>
        <textarea id="body" name="body" required>{{ old('body', $post->body) }}</textarea>
    </div>
    <button type="submit">Update Post</button>
</form>
    

</body>
</html>