<?php

class PanelController
{
    public function index(): void
    {
        exigirSesion();
        vista('panel/index', ['resumen' => Api::llamar('GET', '/admin/resumen')]);
    }
}
