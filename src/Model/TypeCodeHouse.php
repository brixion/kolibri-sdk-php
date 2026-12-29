<?php

declare(strict_types=1);

/**
 * TypeCodeHouse - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeCodeHouse.
 *
 *
 */
enum TypeCodeHouse: string
{
    case A_SPECIAL_ARCHITECTURAL_RESIDENCE = 'A_SpecialArchitecturalResidence';

    case A_BUNGALOW = 'A_Bungalow';

    case A_DYKE_HOUSE = 'A_DykeHouse';

    case A_DRIVEIN_RESIDENCE = 'A_DriveinResidence';

    case A_END_HOUSE = 'A_EndHouse';

    case A_CONNECTED_BUNGALOW = 'A_ConnectedBungalow';

    case A_CONNECTED_SEMI_DETACHED = 'A_ConnectedSemiDetached';

    case A_CONNECTED_HOUSE = 'A_ConnectedHouse';

    case A_MANSION = 'A_Mansion';

    case A_CORNER_HOUSE = 'A_CornerHouse';

    case A_ALMS_HOUSE = 'A_AlmsHouse';

    case A_KWADRANT_WONING = 'A_KwadrantWoning';

    case A_PATIO_BUNGALOW = 'A_PatioBungalow';

    case A_PATIO_HOUSE = 'A_PatioHouse';

    case A_PRACTICE_HOUSE = 'A_PracticeHouse';

    case A_SEMI_BUNGALOW = 'A_SemiBungalow';

    case A_SPLITLEVEL_HOUSE = 'A_SplitlevelHouse';

    case A_INTERMEDIATE_HOUSE = 'A_IntermediateHouse';

    case A_SEMI_DETACHED_HOUSE = 'A_SemiDetachedHouse';

    case A_VILLA = 'A_Villa';

    case A_DETACHED_HOUSE = 'A_DetachedHouse';

    case A_MOBILE_HOME = 'A_MobileHome';

    case B_BUSSINESS_OR_PROFIT_HOUSE = 'B_BussinessOrProfitHouse';

    case B_FARM = 'B_Farm';

    case B_BUNGALOW = 'B_Bungalow';

    case B_DYKE_HOUSE = 'B_DykeHouse';

    case B_END_HOUSE = 'B_EndHouse';

    case B_CONNECTED_SEMI_DETACHED = 'B_ConnectedSemiDetached';

    case B_CONNECTED_HOUSE = 'B_ConnectedHouse';

    case B_CANAL_HOUSE = 'B_CanalHouse';

    case B_HALF_DETACHED_HOUSE = 'B_HalfDetachedHouse';

    case B_MANSION = 'B_Mansion';

    case B_CORNER_HOUSE = 'B_CornerHouse';

    case B_ESTATE = 'B_Estate';

    case B_COUNTRY_HOUSE = 'B_CountryHouse';

    case B_BERTH = 'B_Berth';

    case B_MILL = 'B_Mill';

    case B_PRACTISE_HOUSE = 'B_PractiseHouse';

    case B_SEMI_BUNGALOW = 'B_SemiBungalow';

    case B_INTERMEDIATE_HOUSE = 'B_IntermediateHouse';

    case B_SEMI_DETACHED_HOUSE = 'B_SemiDetachedHouse';

    case B_VILLA = 'B_Villa';

    case B_DETACHED_HOUSE = 'B_DetachedHouse';

    case B_WATER_HOUSE = 'B_WaterHouse';

    case B_FARM_HOUSE = 'B_FarmHouse';

    case B_HOUSE_BOAT = 'B_HouseBoat';

    case B_MOBILE_HOME = 'B_MobileHome';

    case B_MOBILE_HOME_PITCH = 'B_MobileHomePitch';

    case B_LIVING_SHOP = 'B_LivingShop';

    case C_BUNGALOW = 'C_Bungalow';

    case C_END_HOUSE = 'C_EndHouse';

    case C_CONNECTED_BUNGALOW = 'C_ConnectedBungalow';

    case C_CONNECTED_SEMI_DETACHED = 'C_ConnectedSemiDetached';

    case C_CONNECTED_HOUSE = 'C_ConnectedHouse';

    case C_CORNER_HOUSE = 'C_CornerHouse';

    case C_SEMI_BUNGALOW = 'C_SemiBungalow';

    case C_INTERMEDIATE_HOUSE = 'C_IntermediateHouse';

    case C_SEMI_DETACHED = 'C_SemiDetached';

    case C_VILLA = 'C_Villa';

    case C_DETACHED_HOUSE = 'C_DetachedHouse';

    case C_MOBILE_HOUSE = 'C_MobileHouse';

    case D_BUNGALOW = 'D_Bungalow';

    case D_HALF_DETACHED_HOUSE = 'D_HalfDetachedHouse';

    case D_BERTH = 'D_Berth';

    case D_SEMI_BUNGALOW = 'D_SemiBungalow';

    case D_SEMI_DETACHED_HOUSE = 'D_SemiDetachedHouse';

    case D_VILLA = 'D_Villa';

    case D_DETACHED_HOUSE = 'D_DetachedHouse';

    case D_WATER_HOUSE = 'D_WaterHouse';

    case D_HOUSE_BOAT = 'D_HouseBoat';

    case D_MOBILE_HOUSE = 'D_MobileHouse';

    case D_MOBILE_HOUSE_PITCH = 'D_MobileHousePitch';

    case E_INTERMEDIATE_HOUSE = 'E_IntermediateHouse';

    case G_APARTMENT = 'G_Apartment';

    case G_DOWNSTAIRS_HOUSE = 'G_DownstairsHouse';

    case G_STORAGTE = 'G_Storagte';

    case G_BUILDING_PLOT = 'G_BuildingPlot';

    case G_UPSTAIRS_HOUSE = 'G_UpstairsHouse';

    case G_COLLECTIVE_PARKING_SPOT_WITH_RESIDENCES = 'G_CollectiveParkingSpotWithResidences';

    case G_CORRIDOR_FLAT = 'G_CorridorFlat';

    case G_GALLERY_FLAT = 'G_GalleryFlat';

    case G_GARAGE = 'G_Garage';

    case G_MAISONNETTE = 'G_Maisonnette';

    case G_PARKING_SPOT_USABLE_BY_RESIDENCES = 'G_ParkingSpotUsableByResidences';

    case G_PENTHOUSE = 'G_Penthouse';

    case G_PORCH_FLAT = 'G_PorchFlat';

    case H_APARTMENT = 'H_Apartment';

    case H_BEL_ETAGE = 'H_BelEtage';

    case H_DOWNSTAIRS_HOUSE = 'H_DownstairsHouse';

    case H_UPSTAIRS_HOUSE = 'H_UpstairsHouse';

    case H_PORCH_HOUSE = 'H_PorchHouse';

    case H_SOUTERRAIN = 'H_Souterrain';

    case I_APARTMENT = 'I_Apartment';

    case I_PENTHOUSE = 'I_Penthouse';

    case K_APARTMENT = 'K_Apartment';

    case K_DOWNSTAIRS_HOUSE = 'K_DownstairsHouse';

    case K_CORRIDOR_FLAT = 'K_CorridorFlat';

    case K_GALLERY_FLAT = 'K_GalleryFlat';

    case K_SERVICE_FLAT = 'K_ServiceFlat';
}
