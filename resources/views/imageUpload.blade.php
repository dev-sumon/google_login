<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('upload-image') }}" method="POST"enctype="multipart/form-data">
        @csrf
        <input type="file" name="image">
        <button type="submit" >submit</button>
    </form>

    <hr>

    @if(session('imageName'))
        <div style="margin-top: 20px;">
            <h3>Uploaded Image Preview:</h3>
            
            <p><strong>URL:</strong> {{ asset('images/' . session('imageName')) }}</p>
            
            <img src="{{ asset('images/' . session('imageName')) }}" 
                 alt="Uploaded Image" 
                 style="width: 300px; border: 1px solid #ddd; padding: 5px;">
        </div>
    @endif
</body>
</html>