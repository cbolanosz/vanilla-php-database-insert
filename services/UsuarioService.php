<?php

class UsuarioService {
    public function __construct(private UsuarioRepositoryInterface $repo) {}

    public function registrar(string $nombre): void {
        $nombre = trim($nombre);
        if ($nombre === '') {
            throw new InvalidArgumentException("El nombre no puede estar vacío");
        }
        $this->repo->guardar(new Usuario($nombre));
    }
}
