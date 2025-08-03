<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use App\Models\Activity;
use App\Models\Teacher;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;

use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $student = Student::all();
        return view('students.index',['students'=>$student]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $activity = Activity::orderBy('name', 'asc')->get()->pluck('name', 'id');
        $teacher = Teacher::orderBy('name', 'asc')->get()->pluck('name', 'id');

        return view('students.create',['activity'=>$activity],['teacher'=>$teacher]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreStudentRequest $request)
    {
        $params = $request->validated();

        // Upload dan simpan gambar ke storage jika ada file yang diunggah
        if ($request->hasFile('pas_foto')) {
            $image = $request->file('pas_foto');
            $path=$image->store('pas_foto');
            $params['pas_foto'] = $path;
            // Simpan lokasi gambar ke database
            // $student->image = 'student_images/' . $imageName;
            // $student->save();
        }

        if ($student = Student::create($params)){
            $student->activities()->sync($params['activity_ids']);

            return redirect(route('students.index'))->with('success', 'Added!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $teacher = Teacher::orderBy('name', 'asc')->get()->pluck('name', 'id');
        $activity = Activity::orderBy('name', 'asc')->get()->pluck('name', 'id');

        return view('students.edit', ['students' => $student, 'teachers' => $teacher, 'activities' => $activity]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreStudentRequest $request, $id)
    {
        $student = Student::findOrFail($id);
        $params = $request->validated();
    
        $oldImagePath = $student->pas_foto; // Kolom gambar pada tabel mahasiswa
    
        if ($request->hasFile('pas_foto')) {
            $image = $request->file('pas_foto');
            
            // Simpan gambar baru
            $path = $image->store('pas_foto');
            $params['pas_foto'] = $path;
    
            if ($oldImagePath && Storage::exists($oldImagePath)) {
                // Hapus gambar lama dari storage jika ada
                Storage::delete($oldImagePath);
            }
        }
    
        // Lakukan pembaruan data mahasiswa
        if ($student->update($params)) {
            $student->activities()->sync($params['activity_ids']);
            return redirect(route('students.index'))->with('success', 'Updated!');
        } else {
            // Jika terjadi kesalahan saat pembaruan mahasiswa
            if ($request->hasFile('pas_foto')) {
                $newImagePath = $params['pas_foto'] ?? null;
                if ($newImagePath && Storage::exists($newImagePath)) {
                    Storage::delete($newImagePath);
                }
            }
    
            // Kembalikan ke halaman sebelumnya dengan pesan kesalahan
            return back()->with('error', 'Failed to update student.');
        }
    }
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // Hapus gambar terkait sebelum menghapus produk
        if ($student->pas_foto && Storage::exists($student->pas_foto)) {
            Storage::delete($student->pas_foto);
        }
    
        $student->activities()->detach();
    
        if ($student->delete()) {
            return redirect(route('students.index'))->with('success', 'Deleted!');
        }
    
        return redirect(route('students.index'))->with('error', 'Unable to delete this student!');  
    }
}
