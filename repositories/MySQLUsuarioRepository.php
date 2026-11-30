<?php

class MySQLUsuarioRepository implements UsuarioRepositoryInterface {
    public function __construct(private PDO $pdo) {}

    public function guardar(Usuario $usuario): void {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nombre) VALUES (:nombre)");
        $stmt->execute(['nombre' => $usuario->nombre]);
    }
}
