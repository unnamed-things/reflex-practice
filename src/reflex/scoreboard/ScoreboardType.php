<?php

declare(strict_types=1);

namespace reflex\scoreboard;

enum ScoreboardType
{
	case LOBBY;
	case FFA;
	case DUEL;
}