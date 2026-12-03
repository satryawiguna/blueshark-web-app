<?php

namespace App\Helpers;

use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;

class PhoneHelper
{
    /**
     * Extract the country code from a phone number.
     *
     * @param string $phoneNumber
     * @param string|null $defaultRegion
     * @return string|null
     */
    public static function getCountryCode(string $phoneNumber, string $defaultRegion = null): ?string
    {
        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            // Parse the phone number
            $numberProto = $phoneUtil->parse($phoneNumber, $defaultRegion);

            // Get the country code
            return '+' . $numberProto->getCountryCode();
        } catch (NumberParseException $e) {
            return null; // Return null if invalid number
        }
    }

    /**
     * Extract the local phone number (national number) from a phone number.
     *
     * @param string $phoneNumber
     * @param string|null $defaultRegion
     * @return string|null
     */
    public static function getLocalPhoneNumber(string $phoneNumber, string $defaultRegion = null): ?string
    {
        $phoneUtil = PhoneNumberUtil::getInstance();

        try {
            // Parse the phone number
            $numberProto = $phoneUtil->parse($phoneNumber, $defaultRegion);

            // Get the national (local) phone number
            return (string) $numberProto->getNationalNumber();
        } catch (NumberParseException $e) {
            return null; // Return null if invalid number
        }
    }
}
