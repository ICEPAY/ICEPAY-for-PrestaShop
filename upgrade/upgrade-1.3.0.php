<?php
/**
 * 2026 Control Alt Delete BV
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 *
 * You may not use this file except in compliance with the License.
 *
 * @author    Control Alt Delete <info@controlaltdelete.dev>
 * @copyright 2026 Control Alt Delete BV
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

use Icepay\Icepay\Service\ConfigService;

function upgrade_module_1_3_0($module)
{
    (new ConfigService())->encryptStoredMerchantSecret();

    return true;
}
