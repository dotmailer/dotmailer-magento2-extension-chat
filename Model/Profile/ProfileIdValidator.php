<?php

namespace Dotdigitalgroup\Chat\Model\Profile;

class ProfileIdValidator
{
    /**
     * Covers anonymous IDs (anon_<uuid>) and conservative identifiers for known profiles.
     */
    private const PATTERN = '/^[A-Za-z0-9_-]{1,128}$/D';

    /**
     * Check that the profile ID is a well-formed identifier.
     *
     * @param mixed $profileId
     * @return bool
     */
    public function isValid($profileId): bool
    {
        return is_string($profileId) && preg_match(self::PATTERN, $profileId) === 1;
    }
}
