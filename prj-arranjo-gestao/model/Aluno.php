<?php

class Aluno {

    private $id;
    private $nomeCompleto;
    private $cpf;
    private $dataNascimento;
    private $email;
    private $telefone;
    private $status;
    private $nivelVocal;
    private $aulasContratadas;
    private $valorMensalidade;
    private $observacao;
    private $professorId;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNomeCompleto() {
        return $this->nomeCompleto;
    }

    public function setNomeCompleto($nomeCompleto) {
        $this->nomeCompleto = $nomeCompleto;
    }

    public function getCpf() {
        return $this->cpf;
    }

    public function setCpf($cpf) {
        $this->cpf = $cpf;
    }

    public function getDataNascimento() {
        return $this->dataNascimento;
    }

    public function setDataNascimento($dataNascimento) {
        $this->dataNascimento = $dataNascimento;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function setTelefone($telefone) {
        $this->telefone = $telefone;
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function getNivelVocal() {
        return $this->nivelVocal;
    }

    public function setNivelVocal($nivelVocal) {
        $this->nivelVocal = $nivelVocal;
    }

    public function getAulasContratadas() {
        return $this->aulasContratadas;
    }

    public function setAulasContratadas($aulasContratadas) {
        $this->aulasContratadas = $aulasContratadas;
    }

    public function getValorMensalidade() {
        return $this->valorMensalidade;
    }

    public function setValorMensalidade($valorMensalidade) {
        $this->valorMensalidade = $valorMensalidade;
    }

    public function getObservacao() {
        return $this->observacao;
    }

    public function setObservacao($observacao) {
        $this->observacao = $observacao;
    }

    public function getProfessorId() {
        return $this->professorId;
    }

    public function setProfessorId($professorId) {
        $this->professorId = $professorId;
    }
}