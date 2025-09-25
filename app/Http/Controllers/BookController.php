<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    //this mehtod will show list of books
    public function index(Request $request){
        $books = Book::orderBy('created_at', 'DESC');
        if(!empty($request->keyword)){
            $books->where('title', 'like', '%' .$request->keyword. '%');
        }
        $books = $books->withCount('reviews')->withSum('reviews', 'rating')->paginate(5);
        return view('books.list', ['books' => $books]);
    }

    //this method will show the create book page
    public function create(){
        return view('books.create');
    }

    //this method will store a book in db
    public function store(Request $request){
        // dd($request->all());
        $rules = [
            'title' => 'required|min:5',
            'author' => 'required|min:3',
            'status' => 'required'
        ];
 
        if(!empty($request->image)){
            $rules['image'] = 'image';
        }

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()){
            return redirect()->route('books.create')->withInput()->withErrors($validator);
        }


        //save the book in db
        $book = new Book();
        $book->title = $request->title;
        $book->author = $request->author;
        $book->description = $request->description;
        $book->status = $request->status;
        $book->save();

        if(!empty($request->image)){
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = time() . '.' . $ext;
            $image->move(public_path('uploads/books'), $imageName);
            $book->image = $imageName;
            $book->save();    
        }

        return redirect()->route('books.index')->with('success', 'Book added successfully');
    }

    //this method will show the edit book page
    public function edit(int $id){
        $book = Book::findOrFail($id);
        // dd($book);
        return view('books.edit', ['book' => $book]);
    }

    //this mehtod will update a book 
    public function update(int $id, Request $request){
        $book = Book::findOrFail($id);
        $rules = [
            'title' => 'required|min:5',
            'author' => 'required|min:3',
            'status' => 'required'
        ];
 
        if(!empty($request->image)){
            $rules['image'] = 'image';
        }

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()){
            return redirect()->route('books.edit', $book->id)->withInput()->withErrors($validator);
        }


        //save the book in db
        $book->title = $request->title;
        $book->author = $request->author;
        $book->description = $request->description;
        $book->status = $request->status;
        $book->save();

        if(!empty($request->image)){
            File::delete(public_path('uploads/books/'.$book->image));
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = time() . '.' . $ext;
            $image->move(public_path('uploads/books'), $imageName);
            $book->image = $imageName;
            $book->save();    
        }

        return redirect()->route('books.index')->with('success', 'Book Updated successfully');
    }

    //this method  will delete a book from db
    public function destroy(Request $request){
        $book = Book::find($request->id);

        if($book == null){
            session()->flash('error', 'Book Not Found');
            return response()->json([
                'status' => 'false',
                'message' => 'Book Not Found'
            ]);
        } else {
            session()->flash('success', 'Book deleted successfully');
            File::delete(public_path('uploads/books/'.$book->image));
            $book->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Book deleted successfully'
            ]);
        }
    }
}
