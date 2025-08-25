<?php 
  session_start();
  $dados = $_SESSION['pessoas' ];
  $conteudo = json_encode($dados, JSON_PRETTY_PRINT);
  file_put_contents("pessoas.json", $conteudo);
  header("Location: index.php");
  ?>
  <?php
    session_start();
    if (!isset($_SESSION['pessoas'])) {
        $_SESSION['pessoas'] = [];
    }
    if (empty($_SESSION['pessoas'])) {
        $dados= json_decode(file_get_contents("pessoas.json"), true);
        $_SESSION['pessoas'] =$dados;
    }
    // Remover duplicatas com base no campo 'link'
$links_vistos = [];
$pessoas_unicas = [];

foreach ($_SESSION['pessoas'] as $pessoa) {
    if (!in_array($pessoa['link'], $links_vistos)) {
        $links_vistos[] = $pessoa['link'];
        $pessoas_unicas[] = $pessoa;
    }
}

$_SESSION['pessoas'] = $pessoas_unicas;

    $id_edicao = null;
    $nome_edicao = '';
    $link_edicao = '';
    $modo_edicao = false;
    //coração do CRUD
    //DELETE via GET
    if (isset($_GET['acao']) && $_GET['acao'] == 'deletar' && isset($_GET['id'])) {
        $id_para_deletar = $_GET['id'];
        foreach ($_SESSION['pessoas'] as $indice => $pessoa) {
            if ($pessoa['id'] == $id_para_deletar) {
                unset($_SESSION['pessoas'][$indice]);
                break;
            }
        }
        header('Location: index.php');
        exit;
    }
    //Preparar a edição
    if (isset($_GET['acao']) && $_GET['acao'] == 'editar' && isset($_GET['id'])) {
        $id_para_editar = $_GET['id'];
        foreach ($_SESSION['pessoas'] as $pessoa) {
            if ($pessoa['id'] == $id_para_editar) {
                $id_edicao = $pessoa['id'];
                $nome_edicao = $pessoa['nome'];
                $link_edicao = $pessoa['link'];
                $modo_edicao = true; //ativa a edicao no form
                break;
            }
        }
    }
    //criar e atualizar via POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nome = $_POST['nome'];
        $link = $_POST['link'];
        //atualizar
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id_para_atualizar = $_POST['id'];
            foreach ($_SESSION['pessoas'] as $indice => $pessoa) {
                if ($pessoa['id'] == $id_para_atualizar) {
                    $_SESSION['pessoas'][$indice]['nome'] = $nome;
                    $_SESSION['pessoas'][$indice]['link'] = $link;
                    break;
                }
            }
        }
        //criar
        else {
            $nova_pessoa = [
                'id' => uniqid(),
                'nome' => $nome,
                'link' => $link,
            ];
            $_SESSION['pessoas'][] = $nova_pessoa;
        }
        header('Location: index.php');
        exit;

    }
?>
<DOCTYPE html>
    <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>CRUD - PHP/Array</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1, h2 {color: #333; }
                .container { max-width: 800px; margin: auto; }
                form { margin-bottom: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
                form div { margin-bottom: 10px; }
                label { display: block; margin-bottom: 5px; }
                input[type="text"], input[type="link"] { width: calc(100% - 16px); padding: 8px; border: 1px solid #ccc; border-radius: 3px; }
                button { padding: 10px 15px; background-color: #eb4706ff; color: white; border: none; border-radius: 3px; cursor: pointer; }
                button.update { background-color: #007bff; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                a { color: #007bff; text-decoration: none; }
                a.delete { color: #dc3545; margin-left: 10px; }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>CADASTRO DE LINKS </h1>
            
                <form action="index.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id_edicao; ?>">
                    <div>
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome_edicao); ?>" required>
                    </div>
                    <div>
                        <label for="link">link:</label>
                        <input type="link" id="link" name="link" value="<?php echo htmlspecialchars($link_edicao); ?>" required>
                    </div>
                    <div>
                        <?php if ($modo_edicao) :?>
                            <button type ="submit" class="update">atualizar link </button>
                            <?php else: ?>
                                <button type="submit">adicionar link </button>
                                <?php endif; ?>
                    </div>
                </form>
                <a href="index.php"> Gravar dados...</a>
                <h2>links cadastrados</h2>
                <table>
                <thead>
            <tr>
                <th>nome</th>
                <th>link</th>
                <th>Ações</th>
            </tr>                
            </thead>
            <tbody>
                <?php  if(empty($_SESSION['pessoas'])): ?>
                <tr>
                    <td colspan="4">nenhum link cadatrado!</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($_SESSION['pessoas'] as $pessoa): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pessoa['nome']); ?><td>
                            <td><?php echo htmlspecialchars($pessoa['link']); ?><td>
                                    <a href="index.php?acao=editar&id=<?php echo $pesoa['id'];?>">Editar</a>
                                    <a href="index.php?acao=deletar&id=<?php echo $pessoa['id']; ?>" class="delete" onclick="return confirm('tem certeza que deseja excluir esse link ?');">Deletar</a>
                    </td>
                    </tr>
                   <?php endforeach; ?>
                   <?php endif; ?>
                   <br> 

                   
                                </tbody>
            </table>
            </div>
        </body>
    </html>