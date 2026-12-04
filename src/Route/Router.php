<?php

namespace HardJunior\Route;

/**
 * Class HardJunior Router
 *
 * @author Ivamar Júnior <https://github.com/hardjunior>
 * @package HardJunior\route
 */
class Router extends Dispatch
{
    /**
     * Router constructor.
     *
     * @param string $projectUrl
     * @param null|string $separator
     */
    public function __construct(string $projectUrl, ?string $separator = ":")
    {
        parent::__construct($projectUrl, $separator);
    }

    /**
     * @param string $route
     * @param $handler
     * @param string|null $name
     * @param string|null $acesso Política de acesso declarada: sessao | proprio (omitir = a regra normal do menu)
     * @param string|null $motivo Porquê (obrigatório com $acesso)
     */
    public function post(string $route, $handler, ?string $name = null, ?string $acesso = null, ?string $motivo = null): void
    {
        $this->addRoute("POST", $route, $handler, $name, $acesso, $motivo);
    }

    /**
     * @param string $route
     * @param $handler
     * @param string|null $name
     * @param string|null $acesso Política de acesso declarada: sessao | proprio (omitir = a regra normal do menu)
     * @param string|null $motivo Porquê (obrigatório com $acesso)
     */
    public function get(string $route, $handler, ?string $name = null, ?string $acesso = null, ?string $motivo = null): void
    {
        $this->addRoute("GET", $route, $handler, $name, $acesso, $motivo);
    }

    /**
     * @param string $route
     * @param $handler
     * @param string|null $name
     * @param string|null $acesso Política de acesso declarada: sessao | proprio (omitir = a regra normal do menu)
     * @param string|null $motivo Porquê (obrigatório com $acesso)
     */
    public function put(string $route, $handler, ?string $name = null, ?string $acesso = null, ?string $motivo = null): void
    {
        $this->addRoute("PUT", $route, $handler, $name, $acesso, $motivo);
    }

    /**
     * @param string $route
     * @param $handler
     * @param string|null $name
     * @param string|null $acesso Política de acesso declarada: sessao | proprio (omitir = a regra normal do menu)
     * @param string|null $motivo Porquê (obrigatório com $acesso)
     */
    public function patch(string $route, $handler, ?string $name = null, ?string $acesso = null, ?string $motivo = null): void
    {
        $this->addRoute("PATCH", $route, $handler, $name, $acesso, $motivo);
    }

    /**
     * @param string $route
     * @param $handler
     * @param string|null $name
     * @param string|null $acesso Política de acesso declarada: sessao | proprio (omitir = a regra normal do menu)
     * @param string|null $motivo Porquê (obrigatório com $acesso)
     */
    public function delete(string $route, $handler, ?string $name = null, ?string $acesso = null, ?string $motivo = null): void
    {
        $this->addRoute("DELETE", $route, $handler, $name, $acesso, $motivo);
    }
}
