<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

<h1>All Posts</h1>

@foreach($posts as $post)

<div>

<h2>{{ $post->title }}</h2>

<p>{{ $post->content }}</p>

<a href="/posts/{{ $post->id }}">
    <button>View Post</button>
</a>

<hr>

</div>

@endforeach

</body>
</html>