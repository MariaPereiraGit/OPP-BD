<?php
require_once "model.php";

$lista = Produto::listar();

include "view_consulta.php";
