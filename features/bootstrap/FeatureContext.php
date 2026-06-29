<?php

use Behat\Behat\Context\Context;
use Behat\MinkExtension\Context\MinkContext;

class FeatureContext extends MinkContext implements Context
{
    /**
     * Hook chamado antes de cada cenário — placeholder para preparar dados.
     */
    public function prepareDatabase()
    {
        // Implementar preparação de dados se necessário
    }
}
