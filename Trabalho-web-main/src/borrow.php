<?php
    session_start();
    $id_livro = $_GET['id_livro'];
    $id_usuario = $_SESSION['id_usuario'];
    $data_emprestimo = date('Y-m-d');
    $data_devolucao = date('Y-m-d', strtotime('+15 days'));// Define a data de devolução como 15 dias após o empréstimo

    if (!isset($_SESSION['id_usuario'])) {
        header('Location: login.php');
        exit();
    }


    if(isset($_SESSION['id_usuario'])) {
        include 'conexao.php';
         $stmt = $pdo->prepare("SELECT COUNT(*) FROM `aluguel` WHERE `id_usuario` = :id_usuario AND `data_final` >= CURDATE()");

        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->execute();

        $total_emprestimos = $stmt->fetchColumn();

        if ($total_emprestimos >= 5) {
            echo "<script>
                alert('Você atingiu o limite de 5 livros emprestados. Devolva um livro antes de solicitar outro empréstimo.');
                window.location.href='books.php';
            </script>";
            exit();
        } else {
            try {
                $stmt = $pdo->prepare(" INSERT INTO `aluguel` (`id_livro`, `id_usuario`, `data_inicio`, `data_final`) VALUES (:id_livro, :id_usuario, :data_inicio, :data_final)");

                $stmt->bindParam(':id_livro', $id_livro);
                $stmt->bindParam(':id_usuario', $id_usuario);
                $stmt->bindParam(':data_inicio', $data_emprestimo);
                $stmt->bindParam(':data_final', $data_devolucao);

                $stmt->execute();
                    
                    header('Location: books.php');
                    exit();
                } catch (PDOException $e) {
                    echo "Erro ao registrar empréstimo: " . htmlspecialchars($e->getMessage());
                }
                }
        }

   
?>   