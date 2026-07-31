<?php
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Like.php';
require_once __DIR__ . '/../models/Comment.php';

class HomeController extends Controller {
    private $db;
    private $userModel;
    private $postModel;
    private $likeModel;
    private $commentModel;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->userModel = new User($this->db);
        $this->postModel = new Post($this->db);
        $this->likeModel = new Like($this->db);
        $this->commentModel = new Comment($this->db);
    }

    // Auth Pages

    public function login() {
        if ($this->isLoggedIn()) {
            header('Location: /');
            exit;
        }
        $errors = $_SESSION['errors'] ?? [];
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['errors'], $_SESSION['success']);
        $this->view('auth/login', ['errors' => $errors, 'success' => $success]);
    }

    public function register() {
        if ($this->isLoggedIn()) {
            header('Location: /');
            exit;
        }
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        $this->view('auth/register', ['errors' => $errors]);
    }

    // Auth Actions

    public function doLogin() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (!$username || !$password) {
            $errors[] = 'Username dan password wajib diisi.';
        } else {
            $user = $this->userModel->findByUsername($username);
            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Username atau password salah.';
            } else {
                $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
                header('Location: /');
                exit;
            }
        }

        $_SESSION['errors'] = $errors;
        header('Location: /login');
        exit;
    }

    public function doRegister() {
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $errors = [];

        if (!$name) $errors[] = 'Nama wajib diisi.';
        if (!$username) $errors[] = 'Username wajib diisi.';
        if (!$email) $errors[] = 'Email wajib diisi.';
        if (!$password) $errors[] = 'Password wajib diisi.';
        elseif ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';

        if (empty($errors)) {
            if ($this->userModel->findByUsername($username)) {
                $errors[] = 'Username sudah digunakan.';
            } elseif ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email sudah digunakan.';
            } else {
                $this->userModel->create($name, $username, $email, password_hash($password, PASSWORD_DEFAULT));
                $_SESSION['success'] = 'Registrasi berhasil. Silakan login.';
                header('Location: /login');
                exit;
            }
        }

        $_SESSION['errors'] = $errors;
        header('Location: /register');
        exit;
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }

    // Home / Feed

    public function index() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $errors = $_SESSION['errors'] ?? [];
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['errors'], $_SESSION['success']);

        $posts = $this->postModel->all();
        $postIds = array_column($posts, 'id');
        $commentsData = $this->commentModel->allByPostIds($postIds);

        $comments = [];
        foreach ($commentsData as $comment) {
            $comments[$comment['post_id']][] = $comment;
        }

        $likedIds = $this->likeModel->listByUser($currentUser['id']);
        $users = $this->userModel->getAllUsers();

        $this->view('home', [
            'currentUser' => $currentUser,
            'posts' => $posts,
            'comments' => $comments,
            'likedIds' => $likedIds,
            'users' => $users,
            'errors' => $errors,
            'success' => $success,
        ]);
    }

    // Post Actions

    public function createPost() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $text = trim($_POST['text'] ?? '');
        $image = $_FILES['image'] ?? null;
        $filename = '';
        $errors = [];

        if ($image && $image['tmp_name'] && $image['size'] > 0) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($image['type'], $allowed)) {
                $errors[] = 'Hanya file gambar (jpeg/png/gif/webp) yang diizinkan.';
            } else {
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $filename = uniqid('img_') . '.' . $ext;
                move_uploaded_file($image['tmp_name'], __DIR__ . '/../uploads/' . $filename);
            }
        }

        if (!$text && !$filename) {
            $errors[] = 'Post harus berisi teks atau gambar.';
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            header('Location: /');
            exit;
        }

        $this->postModel->create(uniqid('post_'), $currentUser['id'], $text, $filename);
        $_SESSION['success'] = 'Post berhasil dibuat.';
        header('Location: /');
        exit;
    }

    public function like() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $postId = $_POST['post_id'] ?? '';
        if ($this->likeModel->findByUserAndPost($currentUser['id'], $postId)) {
            $this->likeModel->remove($currentUser['id'], $postId);
        } else {
            $this->likeModel->add($currentUser['id'], $postId);
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: $referer");
        exit;
    }

    public function comment() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $postId = $_POST['post_id'] ?? '';
        $text = trim($_POST['comment'] ?? '');

        if ($text) {
            $this->commentModel->add($currentUser['id'], $postId, $text);
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: $referer");
        exit;
    }

    public function deletePost() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $postId = $_POST['post_id'] ?? '';
        $post = $this->postModel->findById($postId);

        if (!$post || (int) $post['user_id'] !== (int) $currentUser['id']) {
            $_SESSION['errors'] = ['Post tidak ditemukan atau bukan milik kamu.'];
        } else {
            if ($post['image'] && file_exists(__DIR__ . '/../uploads/' . $post['image'])) {
                unlink(__DIR__ . '/../uploads/' . $post['image']);
            }
            $this->postModel->delete($postId, $currentUser['id']);
            $_SESSION['success'] = 'Post berhasil dihapus.';
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: $referer");
        exit;
    }

    public function deleteComment() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $commentId = (int) ($_POST['comment_id'] ?? 0);
        if ($this->commentModel->delete($commentId, $currentUser['id'])) {
            $_SESSION['success'] = 'Komentar berhasil dihapus.';
        } else {
            $_SESSION['errors'] = ['Komentar tidak ditemukan atau bukan milik kamu.'];
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header("Location: $referer");
        exit;
    }

    // Post Detail

    public function post(string $postId) {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $post = $this->postModel->findById($postId);
        if (!$post) {
            header('Location: /');
            exit;
        }

        $comments = $this->commentModel->allByPostIds([$postId]);
        $liked = $this->likeModel->findByUserAndPost($currentUser['id'], $postId);

        $this->view('detail_post', [
            'currentUser' => $currentUser,
            'post' => $post,
            'comments' => $comments,
            'liked' => (bool) $liked,
        ]);
    }

    // Profile

    public function profile(string $username) {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $profileUser = $this->userModel->findByUsername($username);
        if (!$profileUser) {
            header('Location: /');
            exit;
        }

        $posts = $this->postModel->findByUserId($profileUser['id']);
        $postsCount = $this->userModel->getPostsCount($profileUser['id']);
        $followersCount = $this->userModel->getFollowersCount($profileUser['id']);
        $followingCount = $this->userModel->getFollowingCount($profileUser['id']);

        $this->view('profile', [
            'currentUser' => $currentUser,
            'profileUser' => $profileUser,
            'posts' => $posts,
            'postsCount' => $postsCount,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount,
        ]);
    }

    public function editProfile() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $errors = $_SESSION['errors'] ?? [];
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['errors'], $_SESSION['success']);

        $this->view('edit_profile', [
            'currentUser' => $currentUser,
            'errors' => $errors,
            'success' => $success,
        ]);
    }

    public function updateProfile() {
        $currentUser = $this->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $errors = [];

        if (!$name) $errors[] = 'Nama wajib diisi.';
        if (!$username) $errors[] = 'Username wajib diisi.';

        $image = $_FILES['profile_pic'] ?? null;
        $profilePic = null;

        if ($image && $image['tmp_name'] && $image['size'] > 0) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($image['type'], $allowed)) {
                $errors[] = 'Hanya file gambar (jpeg/png/gif/webp) yang diizinkan.';
            } else {
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $profilePic = uniqid('profile_') . '.' . $ext;
                move_uploaded_file($image['tmp_name'], __DIR__ . '/../uploads/' . $profilePic);
            }
        }

        if (empty($errors)) {
            $this->userModel->update($currentUser['id'], $name, $username, $bio, $profilePic);
            $_SESSION['success'] = 'Profil berhasil diperbarui.';
            header('Location: /profile/' . urlencode($username));
            exit;
        }

        $_SESSION['errors'] = $errors;
        header('Location: /edit-profile');
        exit;
    }

    // Helpers

    private function getCurrentUser() {
        if (empty($_SESSION['user']['id'])) {
            return null;
        }
        return $this->userModel->findById((int) $_SESSION['user']['id']);
    }

    private function isLoggedIn(): bool {
        return !empty($_SESSION['user']['id']);
    }
}
