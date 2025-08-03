@extends('layouts.app')

@section('title','Menu Student')

@section('contents')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Student</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item active">Student</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <h5 class="card-title">
                            <a class="btn btn-primary" href="{{ route('students.create') }}">New Student</a>
                        </h5>
                        <table class="table table-striped" id="myTable">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Teacher</th>
                                    <th scope="col">Activities</th>
                                    <th scope="col">Score</th>
                                    <th scope="col">Foto</th>
                                    <th scope="">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                @forelse ($students as $student)
                                    <tr>
                                        <td>{{ $student->id }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->alamat }}</td>
                                        <td>{{ ($student->teacher != null) ? $student->teacher->name : '' }}</td>
                                        <td>{{ implode(',', $student->activities->pluck('name')->toArray()) }}</td>
                                        <td>{{ $student->score }}</td>
                                        <td>
                                            @if ($student->pas_foto)
                                                <img src="{{ asset('storage/' . $student->pas_foto) }}" alt="{{ $student->name }}" style="max-width: 100px; max-height: 100px;">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('students.edit', ['id' => $student->id]) }}" class="btn btn-secondary btn-sm">edit</a>
                                            <a href="#" class="btn btn-sm btn-danger" onclick="
                                                event.preventDefault();
                                                if (confirm('Do you want to remove this?')) {
                                                    document.getElementById('delete-row-{{ $student->id }}').submit();
                                                }">
                                                delete
                                            </a>
                                            <form id="delete-row-{{ $student->id }}" action="{{ route('students.destroy', ['id' => $student->id]) }}"
                                            method="POST">
                                                <input type="hidden" name="_method" value="DELETE">
                                                @csrf
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8">
                                            No record found!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/v/dt/dt-1.13.8/datatables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });
</script>
@endsection


