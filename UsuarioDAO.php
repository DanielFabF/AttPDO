<?php

require_once "Conexao.php";

class UsuarioDAO{
    // Cria um atributo private da conexão
    private $conexao;

    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }


    // Método para listar um item pelo id
    public function buscarPorEmail($email){
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $comandoID = $this->conexao->prepare($sql);

        $comandoID->execute([
            "email" => $email
        ]);

        return $comandoID->fetch();
    }

    // Método de atualizar produto
    public function atualizarProduto($id, $nome, $preco, $quantidade){
        $sql = "UPDATE produtos SET nome = :nome, preco = :preco, quantidade = :quantidade WHERE id = :id";

        $comando = $this->conexao->prepare($sql);

        $comando->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade,
            "id" => $id
        ]);
    }


    // Método de excluir produto
    public function excluirPorID($id){
        $sql = "DELETE FROM produtos WHERE id = :id";

        $comando = $this->conexao->prepare($sql);

        $comando->execute([
            "id" => $id
        ]);
    }
}


?>