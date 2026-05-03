<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>All posts</h1>

  <a href="{{ route('post.create') }}">Create New Post</a>
  
  @foreach($posts as $post)
    <div>

      <h2>{{ $post->title }}</h2>
      <p>{{ $post->body }}</p>
      <a href="{{ route('post.edit', $post->id) }}">Edit</a>
      <form action="{{ route('post.destroy',$post->id) }}" method="post" >
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
      </form>
    </div>
  @endforeach
  
</body>
</html>