<?php
namespace NDI\Service\Errors;

class BroNotFoundError extends GGCError
{
    public function __construct(string $controler)
    {
        parent::__construct(
            "There is no dude named \"".self::press($controler)."\".",
            "yea.",
            "1965128691283099701",
            "G0WKIQJacAALXsR"
        );
    }
}