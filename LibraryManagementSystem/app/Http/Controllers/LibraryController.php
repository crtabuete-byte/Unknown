<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LibraryController extends Controller
{
    // ------------------- LOGIN -------------------
    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) {
        if ($request->username == 'admin' && $request->password == 'admin') {
            session(['user' => 'admin']);
            return redirect()->route('dashboard');
        }
        return back()->with('error', 'Invalid username or password.');
    }

    // ------------------- DASHBOARD -------------------
    public function dashboard() {
        $books = session('books', []);
        $students = session('students', []);
        $borrowed = 5; // static demo value

        return view('dashboard', [
            'totalBooks' => count($books),
            'borrowedBooks' => $borrowed,
            'totalUsers' => count($students),
        ]);
    }

    // ------------------- BOOK MANAGEMENT -------------------
    public function books() {
        $books = session('books', []);
        return view('books', compact('books'));
    }

    public function addBook(Request $request) {
        $books = session('books', []);

        $books[] = [
            'id' => count($books) + 1,
            'title' => $request->title,
            'author' => $request->author,
        ];

        session(['books' => $books]);
        return back()->with('success', 'Book added successfully!');
    }

    public function editBook(Request $request, $id) {
        $books = session('books', []);
        foreach ($books as &$book) {
            if ($book['id'] == $id) {
                $book['title'] = $request->title;
                $book['author'] = $request->author;
            }
        }
        session(['books' => $books]);
        return back()->with('success', 'Book updated successfully!');
    }

    public function deleteBook($id) {
        $books = session('books', []);
        $books = array_filter($books, fn($book) => $book['id'] != $id);
        session(['books' => array_values($books)]);
        return back()->with('success', 'Book deleted successfully!');
    }

    // ------------------- STUDENT MANAGEMENT -------------------
    public function students() {
        $students = session('students', []);
        return view('students', compact('students'));
    }

    public function addStudent(Request $request) {
        $students = session('students', []);
        $students[] = [
            'id' => count($students) + 1,
            'name' => $request->name,
            'course' => $request->course,
        ];
        session(['students' => $students]);
        return back()->with('success', 'Student added successfully!');
    }

    public function editStudent(Request $request, $id) {
        $students = session('students', []);
        foreach ($students as &$s) {
            if ($s['id'] == $id) {
                $s['name'] = $request->name;
                $s['course'] = $request->course;
            }
        }
        session(['students' => $students]);
        return back()->with('success', 'Student updated successfully!');
    }

    public function deleteStudent($id) {
        $students = session('students', []);
        $students = array_filter($students, fn($s) => $s['id'] != $id);
        session(['students' => array_values($students)]);
        return back()->with('success', 'Student deleted successfully!');
    }

    // ------------------- BORROW/RETURN -------------------
    public function borrowReturn() {
        $records = [
            ['student_id' => '2023-001', 'book_title' => '1984', 'status' => 'Returned'],
            ['student_id' => '2023-002', 'book_title' => 'The Alchemist', 'status' => 'Pending'],
        ];
        return view('borrow_return', compact('records'));
    }

    // ------------------- REPORTS -------------------
    public function reports() {
        $borrowed = [
            ['book' => '1984', 'borrower' => 'Juan Dela Cruz', 'due_date' => '2025-10-15'],
        ];
        $overdue = [
            ['book' => 'The Alchemist', 'borrower' => 'Maria Santos', 'days_overdue' => 3],
        ];
        return view('reports', compact('borrowed', 'overdue'));
    }
}
