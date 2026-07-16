<?php

interface UsuarioRepositoryInterface {
    public function guardar(Usuario $usuario): void;
}