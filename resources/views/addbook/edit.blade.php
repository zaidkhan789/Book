@extends('layout.app')

@section('main')

<div class="container">
    <div class="row my-5">
        <div class="col-md-3">
            @include('layout.sidebar')
        </div>
        <div class="col-md-9">
            @include('layout.message')
            <div class="card border-0 shadow">
                <div class="card-header  text-white">
                    Edit Book
                </div>
                <div class="card-body">


                    <form action="{{ route('addbook.update', $book->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title',$book->title) }}" placeholder="Title" name="title" id="title" />
                            @error('title')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="author" class="form-label">Author</label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" value="{{ old('author',$book->author) }}" placeholder="Author" name="author" id="author" />
                            @error('author')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" placeholder="Description" cols="30" rows="5">
                                {{ old('description',$book->description) }}
                            </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" id="image" />
                            @error('image')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                            @if (!empty($book->image))
                                <img src="{{ asset('uploads/profile/'. $book->image) }}" class="w-25 my-3" >
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ ($book->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ ($book->status == 0) ? 'selected' : '' }}>Block</option>
                            </select>
                        </div>

                        <button class="btn btn-primary mt-2">Update</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
