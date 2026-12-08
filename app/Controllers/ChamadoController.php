<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\models\Chamado;

class ChamadoController{
    public function index(): void{
        echo "<h2> LogiTech Sistemas - listagem de Chamados</h2>";
        echo "<p> Rota padrão adicionada com sucesso!</p>";
    }

    public function listar(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function criar(): void{
        echo "<h2>LogiTech Sistemas - Formularios de Novo Chamado<h2>";
    }

    public function exibir(): void{
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();
        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($lista,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status){
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarPorStatus($status);
        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($lista,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>