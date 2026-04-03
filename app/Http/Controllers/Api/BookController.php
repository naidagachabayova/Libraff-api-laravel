<?php

namespace App\Http\Controllers\Api;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * Get book details by ID
     * GET /api/getBookById?id={id}
     */
    public function getBookById(Request $request)
    {
        try {
            $id = $request->query('id');

            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book ID is required'
                ], 400);
            }

            $book = Book::findOrFail($id);
            $book->increment('view_count');

            return response()->json($book, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Search books by keyword with pagination
     * GET /api/searchBook?searchQuery={keyword}&pageNumber={pageNumber}&pageCount={pageCount}
     */
    public function searchBook(Request $request)
    {
        try {
            $keyword = $request->query('searchQuery');
            $pageNumber = $request->query('pageNumber', 1);
            $pageCount = $request->query('pageCount', 16);

            if (!$keyword) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query is required'
                ], 400);
            }

            // Calculate offset
            $offset = ($pageNumber - 1) * $pageCount;

            // Search across title, author, publisher, and description
            $query = Book::where('title', 'LIKE', "%{$keyword}%")
                ->orWhere('author', 'LIKE', "%{$keyword}%")
                ->orWhere('publisher', 'LIKE', "%{$keyword}%")
                ->orWhere('description', 'LIKE', "%{$keyword}%");

            // Get total count
            $totalBooks = $query->count();

            // Get paginated books and increment search count
            $books = $query->skip($offset)
                ->take($pageCount)
                ->get();

            // Increment search count for each book
            foreach ($books as $book) {
                $book->increment('search_count');
            }

            return response()->json([
                'totalBookCount' => $totalBooks,
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching books',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get books by category code with pagination
     * GET /api/getBooksByCategoryCode?code={code}&pageNumber={pageNumber}&pageCount={pageCount}
     */
    public function getBooksByCategoryCode(Request $request)
    {
        try {
            $code = $request->query('code');
            $pageNumber = $request->query('pageNumber', 1);
            $pageCount = $request->query('pageCount', 16);

            if (!$code) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category code is required'
                ], 400);
            }

            // Find category by code
            $category = Category::where('code', $code)->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found'
                ], 404);
            }

            // Calculate offset
            $offset = ($pageNumber - 1) * $pageCount;

            // Get total count of books in this category
            $totalBooks = Book::where('categoryCode', $code)->count();

            // Get paginated books
            $books = Book::where('categoryCode', $code)
                ->skip($offset)
                ->take($pageCount)
                ->get();

            return response()->json([
                'totalBookCount' => $totalBooks,
                'firstCategory' => [
                    'categoryName' => $category->name,
                    'categoryCode' => $category->code
                ],
                'secondCategory' => [
                    'categoryName' => '',
                    'categoryCode' => ''
                ],
                'thirdCategory' => [
                    'categoryName' => '',
                    'categoryCode' => ''
                ],
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching books by category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all authors grouped by initial letter
     * GET /api/getAuthors
     */
    public function getAuthors(Request $request)
    {
        try {
            // Get all authors ordered by fullName
            $allAuthors = Author::orderBy('fullName', 'ASC')->get();

            // Group by initial letter
            $groupedAuthors = [];

            foreach ($allAuthors as $author) {
                $initialLetter = strtoupper(substr($author->fullName, 0, 1));

                if (!isset($groupedAuthors[$initialLetter])) {
                    $groupedAuthors[$initialLetter] = [
                        'initialLetter' => $initialLetter,
                        'authors' => []
                    ];
                }

                $groupedAuthors[$initialLetter]['authors'][] = [
                    'id' => $author->id,
                    'fullName' => $author->fullName
                ];
            }

            // Convert to array and sort by initial letter
            $result = [];
            ksort($groupedAuthors);
            
            foreach ($groupedAuthors as $group) {
                $result[] = $group;
            }

            return response()->json([
                'authors' => $result
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching authors',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all categories
     * GET /api/getCategories
     */
    public function getCategories(Request $request)
    {
        try {
            $parentCategories = Category::whereNull('parent_id')
                ->with('children')
                ->orderBy('name', 'ASC')
                ->get();

            $menu = [];
            foreach ($parentCategories as $parent) {
                $menu[] = $this->formatCategory($parent);
            }

            return response()->json([
                'menu' => $menu
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper function to format category with subcategories
     */
    private function formatCategory($category)
    {
        $formatted = [
            'code' => $category->code,
            'name' => $category->name,
            'subCategories' => []
        ];

        if ($category->children && count($category->children) > 0) {
            foreach ($category->children as $child) {
                $formatted['subCategories'][] = $this->formatCategory($child);
            }
        }

        return $formatted;
    }

    /**
     * Get most viewed books this week
     * GET /api/thisWeekMostViewedBooks
     */
    public function thisWeekMostViewedBooks(Request $request)
    {
        try {
            $weekAgo = now()->subWeek();

            $books = Book::where('updated_at', '>=', $weekAgo)
                ->orderBy('view_count', 'DESC')
                ->limit(10)
                ->get()
                ->map(function ($book) {
                    return [
                        'id' => $book->id,
                        'title' => $book->title,
                        'imageSource' => $book->imageSource,
                        'price' => $book->price,
                        'discountPercentage' => $book->discountPercentage,
                        'discountedPrice' => $book->discountedPrice,
                        'rate' => $book->rate,
                        'language' => $book->language,
                        'uniqueCode' => $book->uniqueCode,
                        'description' => $book->description,
                        'categoryCode' => $book->categoryCode,
                        'cover' => $book->cover,
                        'author' => $book->author,
                        'publisher' => $book->publisher,
                        'pageCount' => $book->pageCount
                    ];
                });

            return response()->json([
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching most viewed books',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get most searched books
     * GET /api/mostSearchedBooks
     */
    public function mostSearchedBooks(Request $request)
    {
        try {
            $books = Book::orderBy('search_count', 'DESC')
                ->limit(10)
                ->get()
                ->map(function ($book) {
                    return [
                        'id' => $book->id,
                        'title' => $book->title,
                        'imageSource' => $book->imageSource,
                        'price' => $book->price,
                        'discountPercentage' => $book->discountPercentage,
                        'discountedPrice' => $book->discountedPrice,
                        'rate' => $book->rate,
                        'language' => $book->language,
                        'uniqueCode' => $book->uniqueCode,
                        'description' => $book->description,
                        'categoryCode' => $book->categoryCode,
                        'cover' => $book->cover,
                        'author' => $book->author,
                        'publisher' => $book->publisher,
                        'pageCount' => $book->pageCount
                    ];
                });

            return response()->json([
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching most searched books',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get most recent books from 3Alma
     * GET /api/3AlmaMostRecents
     */
    public function threeAlmaMostRecents(Request $request)
    {
        try {
            $books = Book::where('is_featured', true)
                ->orWhere('publisher', 'LIKE', '%3 Alma%')
                ->orderBy('created_at', 'DESC')
                ->limit(10)
                ->get()
                ->map(function ($book) {
                    return [
                        'id' => $book->id,
                        'title' => $book->title,
                        'author' => $book->author,
                        'imageSource' => $book->imageSource,
                        'description' => $book->description
                    ];
                });

            return response()->json([
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching 3Alma recent books',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get bestsellers of current month
     * GET /api/getBestsellers
     */
    public function getBestsellers(Request $request)
    {
        try {
            $monthStart = now()->startOfMonth();

            $books = Book::where('is_bestseller', true)
                ->where('created_at', '>=', $monthStart)
                ->orderBy('rate', 'DESC')
                ->limit(10)
                ->get();

            return response()->json([
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching bestsellers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}