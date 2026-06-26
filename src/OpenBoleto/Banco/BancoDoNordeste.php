<?php

/*
 * OpenBoleto - Geração de boletos bancários em PHP
 *
 * LICENSE: The MIT License (MIT)
 *
 * Copyright (C) 2013 Estrada Virtual
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this
 * software and associated documentation files (the "Software"), to deal in the Software
 * without restriction, including without limitation the rights to use, copy, modify,
 * merge, publish, distribute, sublicense, and/or sell copies of the Software, and to
 * permit persons to whom the Software is furnished to do so, subject to the following
 * conditions:
 *
 * The above copyright notice and this permission notice shall be included in all copies
 * or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED,
 * INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A
 * PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT
 * HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION
 * OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE
 * SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace OpenBoleto\Banco;

use OpenBoleto\BoletoAbstract;
use OpenBoleto\Exception;

/**
 * Classe boleto Banco Do Nordeste
 *
 * @package    OpenBoleto
 * @author     Rauye Rogiski <http://github.com/rauye>
 * @license    MIT License
 * @version    1.0
 */
class BancoDoNordeste extends BoletoAbstract
{
    /**
     * Código do banco
     * @var string
     */
    protected $codigoBanco = '004';

    /**
     * Localização do logotipo do banco, referente ao diretório de imagens
     * @var string
     */
    protected $logoBanco = 'bnb.jpg';

    /**
     * De acordo com o ramo de atividade, poderão ser utilizadas uma das siglas: DM-
     * Duplicata Mercantil, NP-Nota Promissória, NS-Nota de Seguro, CS-Cobrança
     * Seriada, REC-Recibo, LC-Letras de Câmbio, ND-Nota de Débito, DS-Duplicata de
     * Serviços, Outros
     * @var string
     */
    protected $especieDoc = 'DM';

    /**
     * Linha de local de pagamento
     * @var string
     */
    protected $localPagamento = 'Pagável preferencialmente no Banco do Nordeste até o vencimento';

    /**
     * Define as carteiras disponíveis para este banco
     * @var array
     */
    protected $carteiras = array('11', '41', '21', '47','45','46','50','45','46','04','48','97','51','49','52','58','95','63','53','54','55','57','59','61');

    /**
     * Trata-se de código utilizado para identificar mensagens especificas ao cedente, sendo
     * que o mesmo consta no cadastro do Banco, quando não houver código cadastrado preencher
     * com zeros "000".
     *
     * @var int
     */
    protected $cip = '000';

    /**
     * Digito de Auto Conferencia do Número Bancário.
     * 1 posicao
     * @var int
    */
    protected $digitoAutoConferencia;

    /**
     * Gera o Nosso Número com o dígito verificador
     *
     * @return string
     */
    protected function gerarNossoNumero()
    {
        $numero = static::zeroFill($this->sequencial, 7);
        $resto = static::modulo11($numero, 8)['resto'];
        $this->digitoAutoConferencia = 0;

        if ($resto > 1) {
            $this->digitoAutoConferencia = 11 - $resto;
        }

        return $numero;
    }

    /**
     * Método para gerar o código da posição de 20 a 44
     *
     * @return string
     * @throws \OpenBoleto\Exception
     */
    public function getCampoLivre()
    {
        return self::zeroFill($this->getAgencia(), 4) .
            self::zeroFill($this->getConta(), 7) .
            self::zeroFill($this->getContaDv(), 1) .
            self::zeroFill($this->getNossoNumero(false), 7) .
            $this->digitoAutoConferencia .
            self::zeroFill($this->getCarteira(), 2) .
            '000';
    }

    /**
     * Define o campo CIP do boleto
     *
     * @param int $cip
     * @return Bradesco
     */
    public function setCip($cip)
    {
        $this->cip = $cip;
        return $this;
    }

    /**
     * Retorna o campo CIP do boleto
     *
     * @return int
     */
    public function getCip()
    {
        return $this->cip;
    }

    /**
     * Define nomes de campos específicos do boleto do Bradesco
     *
     * @return array
     */
    public function getViewVars()
    {
        return array(
            'cip' => self::zeroFill($this->getCip(), 3),
            'mostra_cip' => true,
            'nosso_numero' =>
                str_pad( $this->getCarteira(), 2, 0, STR_PAD_LEFT ) . '' .
                str_pad( $this->getNossoNumero(), 11, 0, STR_PAD_LEFT ) . '' .
                $this->digitoAutoConferencia
        );
    }

    public function setSequencial( $sequencial )
    {
        $this->sequencial = $sequencial;
        return $this;
    }
}
