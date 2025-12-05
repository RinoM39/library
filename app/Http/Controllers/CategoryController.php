<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // إنشاء فئة جديدة في قاعدة البيانات
        $category = Category::create($request->all());

        // إرجاع الفئة التي تم إنشاؤها للعميل (201 Created)
        return response()->json($category, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // إرجاع نموذج الفئة
        return response()->json($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // **التحقق من البيانات (Validation)**:
        // التحقق من 'name' مع تجاهل اسم الفئة الحالية
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // تحديث البيانات
        $category->update($request->all());

        // إرجاع الفئة المحدثة
        return response()->json($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        // إرجاع استجابة فارغة تدل على النجاح (204 No Content)
        return response()->json(null, 204);
    }
}
