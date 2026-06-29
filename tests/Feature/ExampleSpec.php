<?php

it('mostra a home', function () {
    get('/')->assertOk();
});
