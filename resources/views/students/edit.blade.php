@extends('layouts.app')

@section('title','Tambah Student')

@section('contents')

<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('students.update', $students->id) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="card mt-5">
                            <div class="card-header">
                                <h3>Edit Product</h3>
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
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $students->name }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ $students->alamat }}"
                                        >
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Teacher</label>
                                    <select name="teacher_id" class="form-control" readonly>
                                        <option value="{{ $students->teacher_id }}" selected>{{ $teachers[$students->teacher_id]}}</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Activity</label>
                                    @php
                                    $selectedCategoryIDs = $students->activities->pluck('id')->toArray();
                                    @endphp
                                    @foreach ($activities as $activityID => $activityName)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="activity_ids[]"
                                            value="{{ $activityID }}" @if(in_array($activityID, $selectedCategoryIDs)) checked
                                            @endif>
                                        <label class="form-check-label">
                                            {{ $activityName }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Score</label>
                                    <input type="text" class="form-control" name="score" value="{{ $students->score }}"
                                        readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Pas Foto</label><br>
                                    <label for="formFile" class="form-label">
                                        <img src="{{ asset('storage/' . $students->pas_foto) }}" class="img-thumbnail" style="width:200px" />
                                    </label>
                                    <input class="form-control" type="file" name="pas_foto" id="pas_foto">
                                </div>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-primary" type="submit">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
@endsection
