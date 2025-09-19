<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	if ($articleObj->createArticle($title, $description, $author_id)) {
		header("Location: ../index.php");
	}

}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	if ($articleObj->updateArticle($article_id, $title, $description)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	echo $articleObj->deleteArticle($article_id);
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

if (isset($_POST['insertCategoryBtn'])) {
	$name = htmlspecialchars(($_POST['category_name']));

	//added this for error
	try {
        $categoryObj ->addCategory($name);
        $_SESSION['message'] = "Category added successfully!";
        $_SESSION['status']  = "200";
    } catch (Exception $e) {
        // user already submitted
        $_SESSION['message'] = $e->getMessage();
        $_SESSION['status']  = "400";
    }
    header("Location: ../manageCategory.php"); // or whatever page lists categories
    exit;
}


if (isset($_POST['updateCategoryBtn'])) {
	$category_id = $_POST['category_id'];
    $name = htmlspecialchars($_POST['category_name']);

	if ($categoryObj->editCategory($category_id) ) {
		$_SESSION['message'] = "Category updated successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../manageCategory.php");

	}
}

if (isset($_POST['deleteCategoryBtn'])) {
	$category_id = $_POST['category_id'];
	if ($categoryObj->deleteCategory($category_id)) {
		$_SESSION['message'] = "Category deleted successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../manageCategory.php");
	}
}