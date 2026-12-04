<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */

namespace Netresearch\NrLandingpage\Service\Workspace\Review;

enum EnterStatus
{
    case Opened;
    case Invalid;
    case Limited;
}
