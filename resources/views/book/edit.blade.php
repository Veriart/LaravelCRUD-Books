<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Books Page - Metschoo Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="#">Metschoo Library</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                    <a class="nav-link" href="#">Features</a>
                    <a class="nav-link" href="#">Pricing</a>
                    <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="row justify-content-center" style="margin-top: 2rem">
            <div class="col-lg-4">
                <h3 class="fw-bold">Books Edit</h3>
                <div class="card">
                    <div class="card-body">
                        <form action="/book/{{ $book->id }}" method="post">
                            @csrf
                            @method('PUT')
                            <label for="">Title</label><br>
                            <input type="text" placeholder="Input your title" name="title"
                                class="form-control" value="{{ $book->title }}"><br>
                            <label for="">Genre</label><br>
                            <input type="text" placeholder="Input your genre" name="genre"
                                class="form-control" value="{{ $book->genre }}"><br>
                            <label for="">Writer</label><br>
                            <input type="text" placeholder="Input your writer" name="writer"
                                class="form-control" value="{{ $book->writer }}"><br>
                            <label for="">Publisher</label><br>
                            <input type="text" placeholder="Input your publisher" name="publisher"
                                class="form-control" value="{{ $book->publisher }}"><br>
                            <label for="">Year Publication</label><br>
                            <input type="text" placeholder="Input your year publication" name="year_publish"
                                class="form-control" value="{{ $book->year_publish }}"><br>
                            <label for="">Pages</label><br>
                            <input type="text" placeholder="Input your pages" name="pages"
                                class="form-control" value="{{ $book->pages }}"><br>
                            <button style="margin-top: 1rem" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
</body>

</html>
