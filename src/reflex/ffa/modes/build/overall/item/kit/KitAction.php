<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item\kit;

enum KitAction
{
    case Save;
    case Discard;
    case Reset;
}
