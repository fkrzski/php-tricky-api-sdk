<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Dto\Addon;
use Fkrzski\TrickyApiSdk\Dto\Character;
use Fkrzski\TrickyApiSdk\Dto\Dlc;
use Fkrzski\TrickyApiSdk\Dto\Item;
use Fkrzski\TrickyApiSdk\Dto\Map;
use Fkrzski\TrickyApiSdk\Dto\Offering;
use Fkrzski\TrickyApiSdk\Dto\Perk;
use Fkrzski\TrickyApiSdk\Dto\Shrine;
use Fkrzski\TrickyApiSdk\Dto\ShrinePerk;
use Fkrzski\TrickyApiSdk\Enums\AddonType;
use Fkrzski\TrickyApiSdk\Enums\Difficulty;
use Fkrzski\TrickyApiSdk\Enums\Gender;
use Fkrzski\TrickyApiSdk\Enums\Height;
use Fkrzski\TrickyApiSdk\Enums\ItemType;
use Fkrzski\TrickyApiSdk\Enums\Rarity;
use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Exceptions\UnexpectedResponseException;
use Fkrzski\TrickyApiSdk\Http\Requests\GetAddonsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetCharactersRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetDlcsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetItemsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetMapsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetOfferingsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetPerksRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetShrineRequest;

mutates(Character::class, Perk::class, Item::class, Addon::class, Offering::class, Map::class, Dlc::class, Shrine::class, ShrinePerk::class, GetCharactersRequest::class, GetPerksRequest::class, GetItemsRequest::class, GetAddonsRequest::class, GetOfferingsRequest::class, GetMapsRequest::class, GetDlcsRequest::class, GetShrineRequest::class);

/**
 * @return array<array-key, mixed>
 */
function fixtureEntry(string $endpoint, string $key): array
{
    /** @var array<string, array<array-key, mixed>> $entries */
    $entries = json_decode(apiFixture($endpoint), true, flags: JSON_THROW_ON_ERROR);

    return $entries[$key] ?? throw new LogicException(sprintf('The %s fixture has no "%s".', $endpoint, $key));
}

it('reads the characters', function (): void {
    $characters = array_column(connectorAnswering(answering(apiFixture('characters')))->characters(), null, 'key');
    $shape = $characters['Shape'];
    $dwight = $characters['Dwight'];

    expect($characters)->toHaveKeys(['Dwight', 'Smoke', 'S53', 'Shape'])->toContainOnlyInstancesOf(Character::class)
        ->and($shape->index)->toBe(268435461)
        ->and($shape->name)->toBe('The Shape')
        ->and($shape->role)->toBe(Role::Killer)
        ->and($shape->difficulty)->toBe(Difficulty::Intermediate)
        ->and($shape->gender)->toBe(Gender::Male)
        ->and($shape->height)->toBe(Height::Tall)
        ->and($shape->dlc)->toBe('halloween')
        ->and($shape->power)->toBe('Item_Slasher_Stalker')
        ->and($shape->perks)->toBe(['Dying_Light', 'Play_With_Your_Food', 'Save_The_Best_For_Last'])
        ->and($shape->bio)->toStartWith('A haunting Killer')
        ->and($shape->story)->toStartWith('Some humans are simply')
        ->and($shape->image)->toBe('UI/Icons/CharPortraits/DLC2/K06_TheShape_Portrait.png')
        ->and($shape->outfit)->toBe(['MM_Head01', 'MM_Body01', 'MM_Knife01'])
        ->and($shape->tunables)->toBe(fixtureEntry('characters', '268435461')['tunables'])
        ->and($shape->payload)->toBe(fixtureEntry('characters', '268435461'))
        ->and($dwight->index)->toBe(0)
        ->and($dwight->role)->toBe(Role::Survivor)
        ->and($dwight->difficulty)->toBe(Difficulty::None)
        ->and($dwight->height)->toBe(Height::Average)
        ->and($dwight->tunables)->toBeEmpty()
        ->and($dwight->dlc)->toBeNull()
        ->and($dwight->power)->toBeNull();
});

it('reads the perks', function (): void {
    $perks = array_column(connectorAnswering(answering(apiFixture('perks')))->perks(), null, 'key');
    $dyingLight = $perks['Dying_Light'];

    expect($perks)->toHaveKeys(['Bond', 'BoonDestroyer', 'DeadHard', 'Dying_Light', 'Sloppy_Butcher'])->toContainOnlyInstancesOf(Perk::class)
        ->and($dyingLight->name)->toBe('Dying Light')
        ->and($dyingLight->role)->toBe(Role::Killer)
        ->and($dyingLight->characterIndex)->toBe(268435461)
        ->and($dyingLight->categories)->toBe(['hinderance'])
        ->and($dyingLight->teachableLevel)->toBeNull()
        ->and($dyingLight->description)->toStartWith('Whenever you hook a Survivor that is not')
        ->and($dyingLight->tunables)->toBe(['actionspeedpenaltypertoken%' => [2, 2.5, 3], 'obsessionactionspeedbonus%' => [33], 'tokensperhook' => [1]])
        ->and($dyingLight->image)->toBe('/Game/UI/UMGAssets/Icons/Perks/DLC2/iconPerks_dyingLight')
        ->and($dyingLight->payload)->toBe(fixtureEntry('perks', 'Dying_Light'))
        ->and($perks['Sloppy_Butcher']->characterIndex)->toBeNull()
        ->and($perks['DeadHard']->categories)->toBe(['navigation', 'adaptation'])
        ->and($perks['DeadHard']->teachableLevel)->toBe(35)
        ->and($perks['BoonDestroyer']->categories)->toBeEmpty();
});

it('reads the items with the killer powers', function (): void {
    $items = array_column(connectorAnswering(answering(apiFixture('items')))->items(), null, 'key');
    $power = $items['Item_Slasher_Stalker'];
    $tape = $items['Item_Camper_OnryoTape'];
    $toolbox = $items['Item_Camper_AnniversaryToolbox'];

    expect($items)->toHaveCount(5)->toContainOnlyInstancesOf(Item::class)
        ->and($power->name)->toBe('Evil Within')
        ->and($power->role)->toBe(Role::Killer)
        ->and($power->type)->toBe(ItemType::Power)
        ->and($power->kind)->toBeNull()
        ->and($power->rarity)->toBe(Rarity::Common)
        ->and($power->inBloodweb)->toBeFalse()
        ->and($power->event)->toBeNull()
        ->and($power->description)->toStartWith('The Shape stalks his prey')
        ->and($power->image)->toBe('/Game/UI/UMGAssets/Icons/Powers/DLC2/T_UI_iconPowers_stalker')
        ->and($power->payload)->toBe(fixtureEntry('items', 'Item_Slasher_Stalker'))
        ->and($tape->name)->toBeNull()
        ->and($tape->role)->toBeNull()
        ->and($tape->description)->toBeNull()
        ->and($toolbox->kind)->toBe('toolbox')
        ->and($toolbox->inBloodweb)->toBeTrue()
        ->and($toolbox->event)->toBe('Anniversary2021')
        ->and($items['Item_LamentConfiguration']->type)->toBe(ItemType::None)
        ->and($items['Item_Camper_AlexsToolbox']->rarity)->toBe(Rarity::VeryRare);
});

it('reads the add-ons', function (): void {
    $addons = array_column(connectorAnswering(answering(apiFixture('addons')))->addons(), null, 'key');
    $hair = $addons['Addon_Stalker_BlondHair'];
    $battery = $addons['Addon_Flashlight_001'];

    expect($addons)->toHaveCount(4)->toContainOnlyInstancesOf(Addon::class)
        ->and($hair->name)->toBe('Blonde Hair')
        ->and($hair->role)->toBe(Role::Killer)
        ->and($hair->type)->toBe(AddonType::PowerAddon)
        ->and($hair->kind)->toBeNull()
        ->and($hair->rarity)->toBe(Rarity::Common)
        ->and($hair->inBloodweb)->toBeTrue()
        ->and($hair->parents)->toBe(['Item_Slasher_Stalker'])
        ->and($hair->description)->toStartWith('A single slightly wavy blond hair.')
        ->and($hair->image)->toBe(fixtureEntry('addons', 'Addon_Stalker_BlondHair')['image'])
        ->and($hair->payload)->toBe(fixtureEntry('addons', 'Addon_Stalker_BlondHair'))
        ->and($battery->role)->toBe(Role::Survivor)
        ->and($battery->type)->toBe(AddonType::ItemAddon)
        ->and($battery->kind)->toBe('flashlight')
        ->and($addons['Addon_GasBomb_19a']->inBloodweb)->toBeFalse()
        ->and($battery->parents)->toBeEmpty();
});

it('reads the offerings', function (): void {
    $offerings = array_column(connectorAnswering(answering(apiFixture('offerings')))->offerings(), null, 'key');
    $wreath = $offerings['ArdentRavenWreath'];

    expect($offerings)->toHaveCount(3)->toContainOnlyInstancesOf(Offering::class)
        ->and($wreath->name)->toBe('Ardent Raven Wreath')
        ->and($wreath->role)->toBe(Role::Killer)
        ->and($wreath->type)->toBe('points')
        ->and($wreath->rarity)->toBe(Rarity::Rare)
        ->and($wreath->tags)->toBe(['stack', 'black', 'notavailableinpartymode'])
        ->and($wreath->retired)->toBeFalse()
        ->and($wreath->description)->toBe(fixtureEntry('offerings', 'ArdentRavenWreath')['description'])
        ->and($wreath->image)->toBe(fixtureEntry('offerings', 'ArdentRavenWreath')['image'])
        ->and($wreath->payload)->toBe(fixtureEntry('offerings', 'ArdentRavenWreath'))
        ->and($offerings['Anniversary2019Offering']->role)->toBeNull()
        ->and($offerings['FullMoonBouquet']->tags)->toBeEmpty();
});

it('reads the maps', function (): void {
    $maps = array_column(connectorAnswering(answering(apiFixture('maps')))->maps(), null, 'key');
    $manor = $maps['Hti_Manor'];
    $mound = $maps['Swp_Mound'];

    expect($maps)->toHaveCount(3)->toContainOnlyInstancesOf(Map::class)
        ->and($manor->name)->toBe('Family Residence')
        ->and($manor->alias)->toBe('family_residence')
        ->and($manor->realm)->toBe('Yamaoka Estate')
        ->and($manor->dlc)->toBe('haiti')
        ->and($manor->description)->toBe(fixtureEntry('maps', 'Hti_Manor')['description'])
        ->and($manor->image)->toBe('UI/Icons/Maps/Haiti/iconMap_Hti_Manor1.png')
        ->and($manor->payload)->toBe(fixtureEntry('maps', 'Hti_Manor'))
        ->and($mound->alias)->toBeNull()
        ->and($mound->dlc)->toBeNull()
        ->and($mound->image)->toBeNull();
});

it('reads the DLCs', function (): void {
    $dlcs = array_column(connectorAnswering(answering(apiFixture('dlc')))->dlcs(), null, 'key');
    $halloween = $dlcs['halloween'];
    $omelet = $dlcs['Omelet'];

    expect($dlcs)->toHaveCount(6)->toContainOnlyInstancesOf(Dlc::class)
        ->and($halloween->name)->toBe('Halloween® Chapter')
        ->and($halloween->steamAppId)->toBe(530711)
        ->and($halloween->releasedAt)->toEqual(new DateTimeImmutable('2016-10-24 13:00:00 UTC'))
        ->and($halloween->payload)->toBe(fixtureEntry('dlc', 'halloween'))
        ->and($omelet->steamAppId)->toBeNull()
        ->and($omelet->releasedAt)->toBeNull()
        ->and($dlcs['LeftBehind']->name)->toBeNull();
});

it('reads the shrine', function (): void {
    $mockClient = answering(apiFixture('shrine'));
    $shrine = connectorAnswering($mockClient)->shrine();

    expect($mockClient->getLastPendingRequest()?->getUrl())->toBe('https://dbd.tricky.lol/api/shrine')
        ->and($shrine->id)->toBe(620)
        ->and($shrine->startsAt)->toEqual(new DateTimeImmutable('2026-11-24 15:00:00 UTC'))
        ->and($shrine->endsAt)->toEqual(new DateTimeImmutable('2026-12-01 14:59:59 UTC'))
        ->and($shrine->perks)->toEqual([
            new ShrinePerk('HexBloodFavor', 100000, 2000),
            new ShrinePerk('K34P01', 100000, 2000),
            new ShrinePerk('S41P01', 100000, 2000),
            new ShrinePerk('S46P02', 100000, 2000),
        ])
        ->and($shrine->payload)->toBe(json_decode(apiFixture('shrine'), true, flags: JSON_THROW_ON_ERROR));
});

it('names the shrine perk whose price is missing', function (): void {
    expect(fn (): Shrine => connectorAnswering(answering('{"id":620,"perks":[{"id":"Bond","bloodpoints":100000}],"start":1,"end":2}'))->shrine())
        ->toThrow(UnexpectedResponseException::class, 'The shrine entry "current.perks.0" has no valid "shards" (integer expected).');
});
