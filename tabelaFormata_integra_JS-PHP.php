<?php
session_start();


if (!isset($_SESSION['nomes'])) {
    $_SESSION['nomes'] = [];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome'])) {
    $nome = htmlspecialchars($_POST['nome']);
    $_SESSION['nomes'][] = $nome;
    exit; 
}


if (isset($_GET['action']) && $_GET['action'] === 'listar') {

    header('Content-Type: application/json');
 header("Location:" .$_SERVER['PHP_SELF']);
    echo json_encode($_SESSION['nomes']);

    exit;

}

$userAgent = $_SERVER['HTTP_USER_AGENT'];

if(strpos($userAgent, 'Chrome') === false){
    
 echo 'Acesso restrito';
    exit;
}

/*


$userAgent = $_SERVER['HTTP_USER_AGENT'];

if (strpos($userAgent, 'Chrome') === false) {
    header('HTTP/1.1 403 Forbidden'); // código de acesso proibido
    echo "Acesso restrito: apenas Chrome é permitido.";
    exit;
}

echo "Bem-vindo, você está no Chrome.";
*/

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Tabela integra PHP + JS</title>
<style>
    body 
    {
        padding: 20px;
     }

    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 8px; border: 1px solid #ccc; text-align: center; }
    th { background: #28a745; color: #fff; }
    input { padding: 6px; }
    button { padding: 6px 12px; background: #28a745; color: #fff; border: none; cursor: pointer; }
    button:hover { background: #218838; }

</style>
</head>
<body>
    <h2>Lista de Nomes (PHP + JS)</h2>

    <form id="formNome" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="text" id="nome" name="nome" placeholder="Digite um nome">
        <button type="submit">Adicionar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
            </tr>
        </thead>
        <tbody id="tabela">
            <!-- preenchido dinamicamente -->
        </tbody>
    </table>

<script>
async function atualizarTabela() {
    const resp = await fetch('action=listar');
    const nomes = await resp.json();
    const tbody = document.getElementById('tabela');
    tbody.innerHTML = '';

    nomes.forEach(nome => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${nome}</td>`;
        tbody.appendChild(tr);
    });
}

document.getElementById('formNome').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    await fetch('', { method: 'POST', body: formData }); // envia pro mesmo PHP
    e.target.reset();
    atualizarTabela();
});

// primeira carga
atualizarTabela();
</script>
</body>
</html>
