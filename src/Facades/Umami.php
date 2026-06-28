<?php

namespace OiLab\OiLaravelUmami\Facades;

use Illuminate\Support\Facades\Facade;
use OiLab\OiLaravelUmami\Client;

/**
 * @method static \OiLab\OiLaravelUmami\Data\WebsiteStatsData stats(?string $websiteId = null, array $options = [], bool $fresh = false)
 * @method static \OiLab\OiLaravelUmami\Data\ActiveVisitorsData activeVisitors(?string $websiteId = null, bool $fresh = false)
 * @method static \OiLab\OiLaravelUmami\Data\PageviewsData pageviews(?string $websiteId = null, array $options = [], bool $fresh = false)
 * @method static \Illuminate\Support\Collection metrics(?string $websiteId = null, array $options = [], bool $fresh = false)
 * @method static \Illuminate\Support\Collection websites(array $options = [])
 * @method static \OiLab\OiLaravelUmami\Data\WebsiteData website(string $websiteId)
 * @method static \OiLab\OiLaravelUmami\Data\WebsiteData createWebsite(array $data)
 * @method static \OiLab\OiLaravelUmami\Data\WebsiteData updateWebsite(string $websiteId, array $data)
 * @method static bool deleteWebsite(string $websiteId)
 * @method static \Illuminate\Support\Collection users()
 * @method static \OiLab\OiLaravelUmami\Data\UserData user(string $userId)
 * @method static \OiLab\OiLaravelUmami\Data\UserData createUser(array $data)
 * @method static \OiLab\OiLaravelUmami\Data\UserData updateUser(string $userId, array $data)
 * @method static bool deleteUser(string $userId)
 * @method static array get(string $path, array $query = [])
 *
 * @see Client
 */
class Umami extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'umami';
    }
}
