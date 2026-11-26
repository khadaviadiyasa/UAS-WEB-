<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class GlobalPortsSeeder extends Seeder
{
    /**
     * Seed major international maritime ports across all continents (UN/LOCODE).
     */
    public function run(): void
    {
        $ports = [
            // Southeast Asia
            ['code' => 'IDJKT', 'name' => 'Pelabuhan Tanjung Priok', 'city' => 'Jakarta Utara', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -6.1018, 'longitude' => 106.8833],
            ['code' => 'IDSUB', 'name' => 'Pelabuhan Tanjung Perak', 'city' => 'Surabaya', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -7.1994, 'longitude' => 112.7336],
            ['code' => 'IDBLW', 'name' => 'Pelabuhan Belawan', 'city' => 'Medan', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => 3.7844, 'longitude' => 98.6853],
            ['code' => 'IDMAK', 'name' => 'Pelabuhan Soekarno-Hatta Makassar', 'city' => 'Makassar', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -5.1167, 'longitude' => 119.4167],
            ['code' => 'IDBTM', 'name' => 'Pelabuhan Batu Ampar', 'city' => 'Batam', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => 1.1567, 'longitude' => 104.0042],
            ['code' => 'IDSRG', 'name' => 'Pelabuhan Tanjung Emas', 'city' => 'Semarang', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -6.9489, 'longitude' => 110.4225],
            ['code' => 'IDBPN', 'name' => 'Pelabuhan Semayang', 'city' => 'Balikpapan', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -1.2725, 'longitude' => 116.8092],
            ['code' => 'SGSIN', 'name' => 'Port of Singapore (PSA)', 'city' => 'Singapore', 'country' => 'Singapore', 'type' => 'PORT', 'latitude' => 1.2903, 'longitude' => 103.8520],
            ['code' => 'MYPKG', 'name' => 'Port Klang', 'city' => 'Klang', 'country' => 'Malaysia', 'type' => 'PORT', 'latitude' => 3.0000, 'longitude' => 101.3900],
            ['code' => 'MYTPP', 'name' => 'Port of Tanjung Pelepas', 'city' => 'Johor', 'country' => 'Malaysia', 'type' => 'PORT', 'latitude' => 1.3622, 'longitude' => 103.5486],
            ['code' => 'THLCH', 'name' => 'Laem Chabang Port', 'city' => 'Chonburi', 'country' => 'Thailand', 'type' => 'PORT', 'latitude' => 13.0827, 'longitude' => 100.8830],
            ['code' => 'VNSGN', 'name' => 'Cat Lai Port (Ho Chi Minh)', 'city' => 'Ho Chi Minh City', 'country' => 'Vietnam', 'type' => 'PORT', 'latitude' => 10.7580, 'longitude' => 106.7975],
            ['code' => 'PHMNL', 'name' => 'Port of Manila', 'city' => 'Manila', 'country' => 'Philippines', 'type' => 'PORT', 'latitude' => 14.5896, 'longitude' => 120.9615],

            // East Asia
            ['code' => 'CNSHA', 'name' => 'Port of Shanghai (Yangshan)', 'city' => 'Shanghai', 'country' => 'China', 'type' => 'PORT', 'latitude' => 31.2304, 'longitude' => 121.4737],
            ['code' => 'CNNBO', 'name' => 'Port of Ningbo-Zhoushan', 'city' => 'Ningbo', 'country' => 'China', 'type' => 'PORT', 'latitude' => 29.8683, 'longitude' => 121.5440],
            ['code' => 'CNSZX', 'name' => 'Port of Shenzhen (Yantian)', 'city' => 'Shenzhen', 'country' => 'China', 'type' => 'PORT', 'latitude' => 22.5731, 'longitude' => 114.2657],
            ['code' => 'CNQDG', 'name' => 'Port of Qingdao', 'city' => 'Qingdao', 'country' => 'China', 'type' => 'PORT', 'latitude' => 36.0671, 'longitude' => 120.3826],
            ['code' => 'CNTXG', 'name' => 'Port of Tianjin', 'city' => 'Tianjin', 'country' => 'China', 'type' => 'PORT', 'latitude' => 38.9868, 'longitude' => 117.7115],
            ['code' => 'HKHKG', 'name' => 'Port of Hong Kong (Kwai Tsing)', 'city' => 'Hong Kong', 'country' => 'China', 'type' => 'PORT', 'latitude' => 22.3372, 'longitude' => 114.1223],
            ['code' => 'TWKHH', 'name' => 'Port of Kaohsiung', 'city' => 'Kaohsiung', 'country' => 'Taiwan', 'type' => 'PORT', 'latitude' => 22.6163, 'longitude' => 120.2819],
            ['code' => 'KRPUS', 'name' => 'Port of Busan', 'city' => 'Busan', 'country' => 'South Korea', 'type' => 'PORT', 'latitude' => 35.1028, 'longitude' => 129.0403],
            ['code' => 'JPTYO', 'name' => 'Port of Tokyo', 'city' => 'Tokyo', 'country' => 'Japan', 'type' => 'PORT', 'latitude' => 35.6192, 'longitude' => 139.7798],
            ['code' => 'JPYOK', 'name' => 'Port of Yokohama', 'city' => 'Yokohama', 'country' => 'Japan', 'type' => 'PORT', 'latitude' => 35.4437, 'longitude' => 139.6380],
            ['code' => 'JPOSA', 'name' => 'Port of Osaka', 'city' => 'Osaka', 'country' => 'Japan', 'type' => 'PORT', 'latitude' => 34.6512, 'longitude' => 135.4293],

            // South Asia & Middle East
            ['code' => 'INNSA', 'name' => 'Jawaharlal Nehru Port (Nhava Sheva)', 'city' => 'Mumbai', 'country' => 'India', 'type' => 'PORT', 'latitude' => 18.9499, 'longitude' => 72.9506],
            ['code' => 'INMAA', 'name' => 'Port of Chennai', 'city' => 'Chennai', 'country' => 'India', 'type' => 'PORT', 'latitude' => 13.0844, 'longitude' => 80.2899],
            ['code' => 'LKCMB', 'name' => 'Port of Colombo', 'city' => 'Colombo', 'country' => 'Sri Lanka', 'type' => 'PORT', 'latitude' => 6.9522, 'longitude' => 79.8444],
            ['code' => 'PKKHI', 'name' => 'Port of Karachi', 'city' => 'Karachi', 'country' => 'Pakistan', 'type' => 'PORT', 'latitude' => 24.8415, 'longitude' => 66.9854],
            ['code' => 'AEJEA', 'name' => 'Jebel Ali Port, Dubai', 'city' => 'Dubai', 'country' => 'United Arab Emirates', 'type' => 'PORT', 'latitude' => 24.9857, 'longitude' => 55.0273],
            ['code' => 'SAJED', 'name' => 'Jeddah Islamic Port', 'city' => 'Jeddah', 'country' => 'Saudi Arabia', 'type' => 'PORT', 'latitude' => 21.4675, 'longitude' => 39.1670],
            ['code' => 'OMSOH', 'name' => 'Port of Sohar', 'city' => 'Sohar', 'country' => 'Oman', 'type' => 'PORT', 'latitude' => 24.4969, 'longitude' => 56.6258],
            ['code' => 'QAHMD', 'name' => 'Hamad Port', 'city' => 'Doha', 'country' => 'Qatar', 'type' => 'PORT', 'latitude' => 25.0258, 'longitude' => 51.6226],

            // Europe & Mediterranean
            ['code' => 'NLRTM', 'name' => 'Port of Rotterdam', 'city' => 'Rotterdam', 'country' => 'Netherlands', 'type' => 'PORT', 'latitude' => 51.9244, 'longitude' => 4.4777],
            ['code' => 'BEANR', 'name' => 'Port of Antwerp-Bruges', 'city' => 'Antwerp', 'country' => 'Belgium', 'type' => 'PORT', 'latitude' => 51.2797, 'longitude' => 4.3545],
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg', 'city' => 'Hamburg', 'country' => 'Germany', 'type' => 'PORT', 'latitude' => 53.5461, 'longitude' => 9.9661],
            ['code' => 'GBFXT', 'name' => 'Port of Felixstowe', 'city' => 'Felixstowe', 'country' => 'United Kingdom', 'type' => 'PORT', 'latitude' => 51.9542, 'longitude' => 1.3094],
            ['code' => 'FRLEH', 'name' => 'Port of Le Havre', 'city' => 'Le Havre', 'country' => 'France', 'type' => 'PORT', 'latitude' => 49.4833, 'longitude' => 0.1167],
            ['code' => 'ESALG', 'name' => 'Port of Algeciras', 'city' => 'Algeciras', 'country' => 'Spain', 'type' => 'PORT', 'latitude' => 36.1275, 'longitude' => -5.4375],
            ['code' => 'ESBCN', 'name' => 'Port of Barcelona', 'city' => 'Barcelona', 'country' => 'Spain', 'type' => 'PORT', 'latitude' => 41.3519, 'longitude' => 2.1642],
            ['code' => 'ITGOA', 'name' => 'Port of Genoa', 'city' => 'Genoa', 'country' => 'Italy', 'type' => 'PORT', 'latitude' => 44.4056, 'longitude' => 8.9125],
            ['code' => 'GRPIR', 'name' => 'Port of Piraeus', 'city' => 'Athens', 'country' => 'Greece', 'type' => 'PORT', 'latitude' => 37.9430, 'longitude' => 23.6331],
            ['code' => 'TRIST', 'name' => 'Port of Ambarli (Istanbul)', 'city' => 'Istanbul', 'country' => 'Turkey', 'type' => 'PORT', 'latitude' => 40.9675, 'longitude' => 28.6786],

            // Africa
            ['code' => 'EGPSD', 'name' => 'Port Said East Terminal', 'city' => 'Port Said', 'country' => 'Egypt', 'type' => 'PORT', 'latitude' => 31.2653, 'longitude' => 32.3019],
            ['code' => 'MAPTM', 'name' => 'Tanger-Med Port', 'city' => 'Tangier', 'country' => 'Morocco', 'type' => 'PORT', 'latitude' => 35.8894, 'longitude' => -5.5028],
            ['code' => 'NGAPP', 'name' => 'Port of Lagos (Apapa)', 'city' => 'Lagos', 'country' => 'Nigeria', 'type' => 'PORT', 'latitude' => 6.4474, 'longitude' => 3.3688],
            ['code' => 'KEMBA', 'name' => 'Port of Mombasa', 'city' => 'Mombasa', 'country' => 'Kenya', 'type' => 'PORT', 'latitude' => -4.0600, 'longitude' => 39.6500],
            ['code' => 'DJJIB', 'name' => 'Port of Djibouti', 'city' => 'Djibouti', 'country' => 'Djibouti', 'type' => 'PORT', 'latitude' => 11.5950, 'longitude' => 43.1333],
            ['code' => 'ZADUR', 'name' => 'Port of Durban', 'city' => 'Durban', 'country' => 'South Africa', 'type' => 'PORT', 'latitude' => -29.8723, 'longitude' => 31.0249],
            ['code' => 'ZACPT', 'name' => 'Port of Cape Town', 'city' => 'Cape Town', 'country' => 'South Africa', 'type' => 'PORT', 'latitude' => -33.9044, 'longitude' => 18.4319],

            // North America
            ['code' => 'USLAX', 'name' => 'Port of Los Angeles', 'city' => 'Los Angeles', 'country' => 'United States', 'type' => 'PORT', 'latitude' => 33.7405, 'longitude' => -118.2720],
            ['code' => 'USLGB', 'name' => 'Port of Long Beach', 'city' => 'Long Beach', 'country' => 'United States', 'type' => 'PORT', 'latitude' => 33.7542, 'longitude' => -118.2165],
            ['code' => 'USNYC', 'name' => 'Port of New York & New Jersey', 'city' => 'New York', 'country' => 'United States', 'type' => 'PORT', 'latitude' => 40.6681, 'longitude' => -74.0451],
            ['code' => 'USSAV', 'name' => 'Port of Savannah', 'city' => 'Savannah', 'country' => 'United States', 'type' => 'PORT', 'latitude' => 32.0835, 'longitude' => -81.0998],
            ['code' => 'USHOU', 'name' => 'Port of Houston', 'city' => 'Houston', 'country' => 'United States', 'type' => 'PORT', 'latitude' => 29.7267, 'longitude' => -95.2654],
            ['code' => 'CAVAN', 'name' => 'Port of Vancouver', 'city' => 'Vancouver', 'country' => 'Canada', 'type' => 'PORT', 'latitude' => 49.2896, 'longitude' => -123.1119],
            ['code' => 'MXZLO', 'name' => 'Port of Manzanillo', 'city' => 'Manzanillo', 'country' => 'Mexico', 'type' => 'PORT', 'latitude' => 19.0544, 'longitude' => -104.3188],

            // Central & South America
            ['code' => 'PAONX', 'name' => 'Port of Colon (Panama Canal)', 'city' => 'Colon', 'country' => 'Panama', 'type' => 'PORT', 'latitude' => 9.3591, 'longitude' => -79.9001],
            ['code' => 'COCTG', 'name' => 'Port of Cartagena', 'city' => 'Cartagena', 'country' => 'Colombia', 'type' => 'PORT', 'latitude' => 10.4050, 'longitude' => -75.5311],
            ['code' => 'BRSSZ', 'name' => 'Port of Santos', 'city' => 'Santos', 'country' => 'Brazil', 'type' => 'PORT', 'latitude' => -23.9608, 'longitude' => -46.3336],
            ['code' => 'ARBUE', 'name' => 'Port of Buenos Aires', 'city' => 'Buenos Aires', 'country' => 'Argentina', 'type' => 'PORT', 'latitude' => -34.5885, 'longitude' => -58.3688],
            ['code' => 'CLVAP', 'name' => 'Port of Valparaiso', 'city' => 'Valparaiso', 'country' => 'Chile', 'type' => 'PORT', 'latitude' => -33.0360, 'longitude' => -71.6296],
            ['code' => 'PECLL', 'name' => 'Port of Callao', 'city' => 'Callao', 'country' => 'Peru', 'type' => 'PORT', 'latitude' => -12.0553, 'longitude' => -77.1456],

            // Oceania
            ['code' => 'AUSYD', 'name' => 'Port Botany, Sydney', 'city' => 'Sydney', 'country' => 'Australia', 'type' => 'PORT', 'latitude' => -33.9715, 'longitude' => 151.2165],
            ['code' => 'AUMEL', 'name' => 'Port of Melbourne', 'city' => 'Melbourne', 'country' => 'Australia', 'type' => 'PORT', 'latitude' => -37.8290, 'longitude' => 144.9182],
            ['code' => 'AUFRE', 'name' => 'Port of Fremantle', 'city' => 'Perth', 'country' => 'Australia', 'type' => 'PORT', 'latitude' => -32.0468, 'longitude' => 115.7440],
            ['code' => 'NZAKL', 'name' => 'Ports of Auckland', 'city' => 'Auckland', 'country' => 'New Zealand', 'type' => 'PORT', 'latitude' => -36.8424, 'longitude' => 174.7770],
        ];

        foreach ($ports as $port) {
            Location::firstOrCreate(['code' => $port['code']], $port);
        }
    }
}
