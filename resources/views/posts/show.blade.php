<!DOCTYPE html>
<html>
<head>
<title>Post Details</title>
</head>
<body>

<h1>{{ $post->title }}</h1>

<p>{{ $post->content }}</p>

<a href="/posts">
    <button>Back</button>
</a>

</body>
</html>