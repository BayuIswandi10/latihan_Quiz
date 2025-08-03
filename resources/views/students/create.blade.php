@extends('layouts.app')

@section('title','Tambah Student')

@section('contents')

<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('students.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card mt-5">
                            <div class="card-header">
                                <h3>Tambah Student</h3>
                            </div>
                            <div class="card-body">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <div class="alert-title"><h4>Whoops!</h4></div>
                                        There are some problems with your input.
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                @if (session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label">ID</label>
                                    <input type="number" class="form-control" name="id" value="{{ old('id') }}" placeholder="id ">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" placeholder="alamat">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Teacher</label>
                                    <select name="teacher_id" class="form-control" >
                                        <option value="">-- Teacher --</option>
                                        @foreach ($teacher as $teacherID => $name)
                                            <option value="{{ $teacherID }}" @selected(old('teacher_id') == $teacherID)>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Activity</label>
                                    @foreach ($activity as $activityID => $activityName)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="activity_ids[]" value="{{ $activityID }}">
                                            <label class="form-check-label">
                                                {{ $activityName }}
                                            </label>
                                        </div>
                                    @endforeach    
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Score</label> 
                                    <input type="number" class="form-control" name="score" value="{{ old('score') }}" placeholder="score">
                                </div>
                                <div class="mb-3">
                                    <label for="pas_foto">Image</label>
                                    <input type="file" id="pas_foto" class="form-control"name="pas_foto">
                                </div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" type="submit">Create</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
@endsection