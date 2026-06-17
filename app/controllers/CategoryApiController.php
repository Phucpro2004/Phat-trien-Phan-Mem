<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryApiController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // GET /api/Category - Lấy danh sách
    public function index()
    {
        header('Content-Type: application/json');
        echo json_encode($this->categoryModel->getCategories());
    }

    // GET /api/Category/{id} - Lấy 1 danh mục
    public function show($id)
    {
        header('Content-Type: application/json');
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            echo json_encode($category);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Category not found']);
        }
    }

    // POST /api/Category - Thêm danh mục
    public function store()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true); // Đọc JSON thô [cite: 89, 91]
        
        $result = $this->categoryModel->addCategory($data);
        
        if ($result) {
            http_response_code(201); // Created [cite: 76]
            echo json_encode(['message' => 'Category created successfully']);
        } else {
            http_response_code(400); // Bad Request [cite: 76]
            echo json_encode(['message' => 'Failed to create category']);
        }
    }

    // PUT /api/Category/{id} - Cập nhật
    public function update($id)
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        
        if ($this->categoryModel->updateCategory($id, $data)) {
            echo json_encode(['message' => 'Category updated successfully']);
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Failed to update category']);
        }
    }

    // DELETE /api/Category/{id} - Xóa
    public function destroy($id)
    {
        header('Content-Type: application/json');
        if ($this->categoryModel->deleteCategory($id)) {
            echo json_encode(['message' => 'Category deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Category not found']);
        }
    }
}
?>