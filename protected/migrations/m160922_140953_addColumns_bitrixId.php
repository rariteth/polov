<?php
/**
 * Class m160922_140953_addColumns_bitrixId
 *
 * Данная миграция добавляет столбец к структурным таблицам bitrix_id
 * bitrix_id - это ИД из 1С-битрикс, нужен в первую очередь для сохранения содержимого выгрузок
 *
 * Так же эта миграция проставляет sync_id и добавляет индексы к некоторым таблицам.
 */

class m160922_140953_addColumns_bitrixId extends CDbMigration
{
	private $sections = [
		['id' => 1, 	'bitrix_id' => '3694', 'sync_id' => 'e66c5e7e-b2b9-4f4e-b271-1bbdfd495c3c'],
		['id' => 2, 	'bitrix_id' => '3802', 'sync_id' => '7e365bfc-5a83-4c21-a674-66e04468fc9d'],
		['id' => 3, 	'bitrix_id' => '2694', 'sync_id' => '4cc1912e-318d-4eb4-8967-9e1596b27655'],
		['id' => 4, 	'bitrix_id' => '2725', 'sync_id' => 'fd6e6886-e249-4091-a0b5-20041004dd3a'],
		['id' => 5, 	'bitrix_id' => '2749', 'sync_id' => '75371d52-2a31-469f-a89e-a59d27ab2b1d'],
		['id' => 6, 	'bitrix_id' => '2772', 'sync_id' => '18d768b0-9957-42f4-9de3-47f7f69e1dd5'],
		['id' => 7, 	'bitrix_id' => '2795', 'sync_id' => 'f8649c81-c3c0-4a11-a514-9e13330a5c3b'],
		['id' => 8, 	'bitrix_id' => '2807', 'sync_id' => 'df897378-e8cb-4694-a871-5a064fd210a0'],
		['id' => 9, 	'bitrix_id' => '2802', 'sync_id' => '434b569a-1b36-48af-9484-2f96cfdb25bd'],
		['id' => 10, 	'bitrix_id' => '2827', 'sync_id' => '5f6dd469-dc13-43ed-ba36-72bf08d3352c'],
		['id' => 11, 	'bitrix_id' => '3812', 'sync_id' => '108a8441-4674-4f14-bbb3-97cde13a3804'],
		['id' => 12, 	'bitrix_id' => '2832', 'sync_id' => '39c3bbb3-bced-47c6-a445-d1469d207466'],
		['id' => 13, 	'bitrix_id' => '3721', 'sync_id' => 'cb8454ef-f8cf-4192-8be8-cc6628000ce8'],
		['id' => 14, 	'bitrix_id' => '3748', 'sync_id' => '3ceb970e-778d-46bc-b646-c4c0a6a6517c'],
		['id' => 15, 	'bitrix_id' => '3737', 'sync_id' => '3aa795ae-efb0-4564-aa3b-32fd78fe50ce'],
		['id' => 16, 	'bitrix_id' => '2893', 'sync_id' => '3c96b37e-2afd-4ec4-bca7-1256e20bd190'],
		['id' => 17, 	'bitrix_id' => '2929', 'sync_id' => '0d1e644a-a377-4c95-8752-0bab1d4416bd'],
		['id' => 18, 	'bitrix_id' => '2869', 'sync_id' => '3ac852a3-415d-452f-8fe3-5a11e35ed488'],
		['id' => 19, 	'bitrix_id' => '2915', 'sync_id' => '68ecffe7-d57c-48d0-b472-002368a05340'],
		['id' => 20, 	'bitrix_id' => '2844', 'sync_id' => '61ee70a9-3e8e-491b-86b4-d33973787046'],
		['id' => 21, 	'bitrix_id' => '2945', 'sync_id' => '7cae9a13-761c-4c2f-ad63-604d75546748'],
		['id' => 23, 	'bitrix_id' => '4287', 'sync_id' => '599ed7e1-e4e9-423b-b7eb-c7b158870848'],
	];

	private $types = [
		['id' => 1,			'bitrix_id' => '3695', 'sync_id' => '4b6faca5-f918-458f-a962-4d0ad2c3770f',],
		['id' => 2,			'bitrix_id' => '3777', 'sync_id' => '449b17f6-9f18-41cd-8ee8-ff8cb3e4e1e8',],
		['id' => 3,			'bitrix_id' => '3804', 'sync_id' => '95622eda-472f-4a1b-8674-140e2ccb0a89',],
		['id' => 4,			'bitrix_id' => '3805', 'sync_id' => '0951001d-f4c1-4e83-8e43-7b0ca2e2d802',],
		['id' => 5,			'bitrix_id' => '3803', 'sync_id' => '9b7e9067-6ed4-492a-8682-60a5da9deb08',],
		['id' => 6,			'bitrix_id' => '2695', 'sync_id' => '3919c2e6-6726-4722-b5e3-bb795baa1eb7',],
		['id' => 7,			'bitrix_id' => '2701', 'sync_id' => 'e953d8f5-2893-4b39-9c5d-e7cd37008cf3',],
		['id' => 8,			'bitrix_id' => '2716', 'sync_id' => 'e5a6c6b8-8013-4676-bccf-5009d31477ff',],
		['id' => 9,			'bitrix_id' => '3818', 'sync_id' => '05b69b5f-a54b-405e-af36-c812fad1ec4f',],
		['id' => 10,		'bitrix_id' => '2723', 'sync_id' => 'ec47f1e6-9fa3-4a58-b193-94114c467a25',],
		['id' => 11,		'bitrix_id' => '2719', 'sync_id' => '6632bb01-46dc-4cd2-9fb2-f6358da3ce6f',],
		['id' => 12,		'bitrix_id' => '2706', 'sync_id' => 'e6d50313-daed-47eb-b065-17fa85b08e85',],
		['id' => 13,		'bitrix_id' => '2711', 'sync_id' => '6b8bfcdf-4bff-463f-8810-2916a55659f4',],
		['id' => 14,		'bitrix_id' => '2731', 'sync_id' => '3964523f-59fc-4a52-9a7d-438e9f7c369d',],
		['id' => 15,		'bitrix_id' => '2727', 'sync_id' => 'f692f795-fe4d-4699-8824-51c9fd208573',],
		['id' => 16,		'bitrix_id' => '2733', 'sync_id' => '48c38612-9b6f-4710-b402-97f882a22f10',],
		['id' => 17,		'bitrix_id' => '2767', 'sync_id' => 'f4c12d9d-68d2-4f38-ba83-e54e471d9eb1',],
		['id' => 18,		'bitrix_id' => '2724', 'sync_id' => '170ab35d-69ec-4712-b054-43a13124ea88',],
		['id' => 19,		'bitrix_id' => '2759', 'sync_id' => 'ec642776-9a9d-4ae6-a363-6855aa34a690',],
		['id' => 20,		'bitrix_id' => '2757', 'sync_id' => '949ed542-c5aa-4b31-a29f-272d8ae07360',],
		['id' => 21,		'bitrix_id' => '2758', 'sync_id' => '5c79653d-e48e-4a4e-8726-f5bf5332d2db',],
		['id' => 22,		'bitrix_id' => '2756', 'sync_id' => '7e286083-cc36-4310-97c6-87499026d866',],
		['id' => 23,		'bitrix_id' => '2732', 'sync_id' => '6fe84f82-f462-4bcd-9791-871a0e83171b',],
		['id' => 24,		'bitrix_id' => '2739', 'sync_id' => '4d1ec193-938c-46ec-8dcb-eb65eac22e80',],
		['id' => 25,		'bitrix_id' => '4290', 'sync_id' => 'a90d5d47-adad-43e5-8e93-66df9270a74a',],
		['id' => 26,		'bitrix_id' => '2742', 'sync_id' => 'dcac9757-7a4a-4deb-a888-a092f6a434a6',],
		['id' => 27,		'bitrix_id' => '2761', 'sync_id' => 'de09d28e-8784-464e-a482-04c4305ddf25',],
		['id' => 28,		'bitrix_id' => '2762', 'sync_id' => '985c39c4-cc2f-4b6a-ba2f-7b41151d1eaf',],
		['id' => 29,		'bitrix_id' => '2768', 'sync_id' => '82daed8b-087d-41d4-a9fe-d1939a8d0208',],
		['id' => 30,		'bitrix_id' => '2728', 'sync_id' => '70d0f9d9-fef5-43d4-b279-c51c8c49cf03',],
		['id' => 31,		'bitrix_id' => '2746', 'sync_id' => 'b8bc5c2e-8919-4bc4-824f-eccfbc6ce8e9',],
		['id' => 32,		'bitrix_id' => '2740', 'sync_id' => 'a47ff5f1-f90b-40e6-a213-752e8a154ac7',],
		['id' => 33,		'bitrix_id' => '2763', 'sync_id' => 'bc1d8e78-4a6a-4ea9-a8be-4eb23e18cd48',],
		['id' => 34,		'bitrix_id' => '2783', 'sync_id' => 'e58ffa7a-5d62-4e20-899d-99a2857e3252',],
		['id' => 35,		'bitrix_id' => '2745', 'sync_id' => '7e5cae3b-16d9-4d32-aeb7-86ca9f49e00b',],
		['id' => 36,		'bitrix_id' => '2744', 'sync_id' => '45c09bd2-dd54-41a7-af5c-7f5ac2678755',],
		['id' => 37,		'bitrix_id' => '2735', 'sync_id' => '9c9474c5-b489-43dc-bba7-931dc49982ba',],
		['id' => 38,		'bitrix_id' => '2775', 'sync_id' => 'b5f6a8af-52a7-43f4-88a7-0527429cc97a',],
		['id' => 39,		'bitrix_id' => '2743', 'sync_id' => 'd828b45c-3b3e-4732-a21a-d31abd11bd46',],
		['id' => 40,		'bitrix_id' => '2769', 'sync_id' => 'f0d138dd-1328-4b74-aca0-c181871004b3',],
		['id' => 41,		'bitrix_id' => '2780', 'sync_id' => 'b39ac004-cc6c-4e88-abcb-ab76b9938b4a',],
		['id' => 42,		'bitrix_id' => '2785', 'sync_id' => '0b531703-ba62-45fb-b909-34a949d8552f',],
		['id' => 43,		'bitrix_id' => '2774', 'sync_id' => '73271238-6cee-4cc2-b81c-2ee3cac59888',],
		['id' => 44,		'bitrix_id' => '2776', 'sync_id' => '1c0e994c-ede2-436e-856b-9b12d5ca7fb1',],
		['id' => 45,		'bitrix_id' => '2737', 'sync_id' => '367ebeda-d586-4975-80ce-2d46492bddd4',],
		['id' => 46,		'bitrix_id' => '2741', 'sync_id' => '8b39eb51-9a96-4c57-8a3d-231d60618c32',],
		['id' => 47,		'bitrix_id' => '2787', 'sync_id' => '76fddb0a-b47b-4d4b-bb47-0710f4cd8a29',],
		['id' => 48,		'bitrix_id' => '2751', 'sync_id' => '4621b184-4287-4a1c-a9c6-e59c1d628a3a',],
		['id' => 49,		'bitrix_id' => '2734', 'sync_id' => '94b0470d-05a3-4f84-b50f-aaaa9a7d2f23',],
		['id' => 50,		'bitrix_id' => '2738', 'sync_id' => '1aa6bd43-d002-48c2-a817-65e29a254823',],
		['id' => 51,		'bitrix_id' => '2788', 'sync_id' => 'b41f2a55-952a-42bb-a575-85f1a2311c02',],
		['id' => 52,		'bitrix_id' => '2782', 'sync_id' => '9878bc5d-9b8b-4c31-937b-4f5c3dc22d36',],
		['id' => 53,		'bitrix_id' => '2786', 'sync_id' => 'cc130ec4-8027-4f73-8566-80a6adb6fb72',],
		['id' => 54,		'bitrix_id' => '2730', 'sync_id' => 'c10e9f16-be0a-4bb0-9237-6d322b365188',],
		['id' => 55,		'bitrix_id' => '2736', 'sync_id' => '28651013-0d9e-4217-8a87-96c7d23bff79',],
		['id' => 56,		'bitrix_id' => '2770', 'sync_id' => 'a13402e4-53d2-4f41-afcd-675a2cf3c50c',],
		['id' => 57,		'bitrix_id' => '2773', 'sync_id' => '32458bd0-91a5-4240-8c45-1acc2818dc91',],
		['id' => 58,		'bitrix_id' => '2747', 'sync_id' => '448b3ecd-3278-449f-bcec-828941b95c90',],
		['id' => 59,		'bitrix_id' => '2790', 'sync_id' => '96d5ce32-663a-4353-9a7f-bc2953fbff08',],
		['id' => 60,		'bitrix_id' => '2766', 'sync_id' => '290405ac-5882-4ad0-802d-4e35112753be',],
		['id' => 61,		'bitrix_id' => '2755', 'sync_id' => '99b44f63-34ad-4961-b1c7-04beac86c7bb',],
		['id' => 62,		'bitrix_id' => '2777', 'sync_id' => 'e2e5db34-d9a4-4e1f-8d12-67dde58e918b',],
		['id' => 63,		'bitrix_id' => '2778', 'sync_id' => 'd3327538-baea-45a3-8c9f-41ed8c7bdb29',],
		['id' => 64,		'bitrix_id' => '2792', 'sync_id' => '49fae388-2c74-4341-9477-91207ac7ebed',],
		['id' => 65,		'bitrix_id' => '2781', 'sync_id' => '4001ac49-fcc3-4b10-a6da-f15a872da95a',],
		['id' => 66,		'bitrix_id' => '2760', 'sync_id' => '8411874c-e43f-4344-9a04-d7ed27496e3a',],
		['id' => 67,		'bitrix_id' => '2754', 'sync_id' => '0e1fb317-185f-43eb-8c5a-a4538aca9117',],
		['id' => 68,		'bitrix_id' => '2791', 'sync_id' => '5a87c462-40aa-4aab-ac63-a0c6b9377a4b',],
		['id' => 69,		'bitrix_id' => '2753', 'sync_id' => 'a5b2f97d-c3b3-4987-b176-8c0df182e1cc',],
		['id' => 70,		'bitrix_id' => '2726', 'sync_id' => '0c18aaaa-6a62-47e0-b4b7-cb72d75abb7c',],
		['id' => 71,		'bitrix_id' => '2750', 'sync_id' => '59693fea-88e2-4b2f-95c1-db921e4294db',],
		['id' => 72,		'bitrix_id' => '2752', 'sync_id' => '8f89845f-1f82-4f50-9191-b83103dad179',],
		['id' => 73,		'bitrix_id' => '2729', 'sync_id' => '6c7b7481-a7fd-4d72-8dc6-91b8b0d7d620',],
		['id' => 74,		'bitrix_id' => '3014', 'sync_id' => '75dcb1aa-00e3-499f-af9a-56de7f591a4b',],
		['id' => 75,		'bitrix_id' => '2784', 'sync_id' => '63bcb414-009b-417b-bf75-051d18f7714c',],
		['id' => 76,		'bitrix_id' => '3764', 'sync_id' => 'b884338b-3da5-4127-9014-2bc2c4bab0bc',],
		['id' => 77,		'bitrix_id' => '2793', 'sync_id' => 'd127dd15-f7cb-4b28-adae-cf73cf467cae',],
		['id' => 78,		'bitrix_id' => '3765', 'sync_id' => 'ac2c37e9-5fc5-4f49-95f5-2edf2a2f563f',],
		['id' => 79,		'bitrix_id' => '2789', 'sync_id' => 'be7af37b-6ed7-4087-ac32-d29a7642ab3a',],
		['id' => 80,		'bitrix_id' => '2797', 'sync_id' => 'bb5b62f4-7ae0-402b-aa7b-088bc580c04a',],
		['id' => 81,		'bitrix_id' => '2796', 'sync_id' => '2c2d5d05-3ec8-400f-952f-6f4c030c7f05',],
		['id' => 82,		'bitrix_id' => '2799', 'sync_id' => 'cc91d64c-77c9-41cc-95d1-411cbc7e2a57',],
		['id' => 83,		'bitrix_id' => '2800', 'sync_id' => 'd7c49f6b-54b1-463e-a473-e8e669254319',],
		['id' => 84,		'bitrix_id' => '2817', 'sync_id' => 'd7ac289b-077a-44ee-a63b-a255edf0ea05',],
		['id' => 85,		'bitrix_id' => '3018', 'sync_id' => '03e54d7f-166c-4faa-842d-74157ac0c2a5',],
		['id' => 86,		'bitrix_id' => '2804', 'sync_id' => 'bf0fdc93-6ac0-4527-bab3-bc1e8d7a4a43',],
		['id' => 87,		'bitrix_id' => '2803', 'sync_id' => '9c696562-11dd-435b-a932-1ba89ec2def5',],
		['id' => 88,		'bitrix_id' => '2813', 'sync_id' => '9037eec5-0f96-49e3-858b-f569813d55a3',],
		['id' => 89,		'bitrix_id' => '2818', 'sync_id' => '5d3c6dd9-a425-4bd9-9a25-cae5fb522b89',],
		['id' => 90,		'bitrix_id' => '2820', 'sync_id' => '91d851f8-3772-47a0-9eb8-00672b28a656',],
		['id' => 91,		'bitrix_id' => '2816', 'sync_id' => '48fbcbd4-4a45-4af2-8211-ca825dc7bd2f',],
		['id' => 92,		'bitrix_id' => '2805', 'sync_id' => '600c8481-0071-4df3-bae5-6708d041a4f5',],
		['id' => 93,		'bitrix_id' => '2823', 'sync_id' => '3a845bfb-fed7-41e0-9e8c-781551c9d314',],
		['id' => 94,		'bitrix_id' => '2974', 'sync_id' => 'b0567fcc-2712-4786-a2c1-83910403f430',],
		['id' => 95,		'bitrix_id' => '2822', 'sync_id' => '767cf0a1-745e-4e72-91a6-1379cd9f6dda',],
		['id' => 96,		'bitrix_id' => '2828', 'sync_id' => '46257339-eeb0-4ac5-84d2-d70094eaff3c',],
		['id' => 97,		'bitrix_id' => '2829', 'sync_id' => 'f9640d4e-e7f7-4c91-8306-a490df801e9b',],
		['id' => 98,		'bitrix_id' => '2825', 'sync_id' => '14591e27-e4be-42ec-99cf-7307cab45e24',],
		['id' => 99,		'bitrix_id' => '2798', 'sync_id' => '39f1eafa-186b-4444-a256-d7a572067b70',],
		['id' => 100,		'bitrix_id' => '2814', 'sync_id' => '6d00332d-8fae-4f3b-9858-8c626e6fd060',],
		['id' => 101,		'bitrix_id' => '2809', 'sync_id' => '10f7b584-d84d-4a55-82c7-2cf193d27da4',],
		['id' => 102,		'bitrix_id' => '2815', 'sync_id' => '32ea9b28-9570-4812-ab74-1425301b5e42',],
		['id' => 103,		'bitrix_id' => '2830', 'sync_id' => '03230060-ca6a-48d6-a023-33cd67cf3ace',],
		['id' => 104,		'bitrix_id' => '2824', 'sync_id' => '4b3aeaf3-4a81-4199-b171-a7d6f780cc74',],
		['id' => 105,		'bitrix_id' => '2810', 'sync_id' => '4d4aff8b-3245-4320-a76f-1fb1216c4f95',],
		['id' => 106,		'bitrix_id' => '2839', 'sync_id' => 'bc090001-9c36-4829-88e5-23dc4f70d448',],
		['id' => 107,		'bitrix_id' => '2835', 'sync_id' => '035e55b0-9274-4e57-bb5f-87fa895db1b4',],
		['id' => 108,		'bitrix_id' => '2836', 'sync_id' => '2bed42ad-173b-4fe5-b7dd-77572d09c0f5',],
		['id' => 109,		'bitrix_id' => '2831', 'sync_id' => '25569e2b-b789-4755-a6db-82f9ae0fbc28',],
		['id' => 110,		'bitrix_id' => '3819', 'sync_id' => '925b5beb-8eac-4726-9bac-df6992b734ae',],
		['id' => 111,		'bitrix_id' => '3725', 'sync_id' => '6ebd3b77-bf00-4f46-87d2-80fb0f9962e2',],
		['id' => 112,		'bitrix_id' => '3724', 'sync_id' => '3d22f297-953d-4f56-8f0f-91a1e42fb749',],
		['id' => 113,		'bitrix_id' => '3722', 'sync_id' => '174c3c2f-551a-445a-a164-c07ef335eb8a',],
		['id' => 114,		'bitrix_id' => '3723', 'sync_id' => '4bd85932-d698-40d6-bc6b-b527a3ffac95',],
		['id' => 115,		'bitrix_id' => '3740', 'sync_id' => '98d9e180-641b-40bb-a787-24adefc3987b',],
		['id' => 116,		'bitrix_id' => '2896', 'sync_id' => 'ed92ceec-3624-41fc-9f2c-f404212b205d',],
		['id' => 117,		'bitrix_id' => '2942', 'sync_id' => '89562cc5-88f0-4aa8-8719-a896976f273e',],
		['id' => 118,		'bitrix_id' => '2895', 'sync_id' => '3382d9fe-3138-43ad-b3c7-85d3783557f4',],
		['id' => 119,		'bitrix_id' => '2870', 'sync_id' => '91494519-50a7-44f2-a681-d11cd9db6b96',],
		['id' => 120,		'bitrix_id' => '2894', 'sync_id' => '82eaf13f-f3a2-4ef3-902f-b37c13aff32d',],
		['id' => 121,		'bitrix_id' => '2918', 'sync_id' => '3d058791-b4b6-4cec-90ee-a0d086a48ab1',],
		['id' => 122,		'bitrix_id' => '2898', 'sync_id' => '0eff40e9-4b8c-4c74-a84c-97a83787c489',],
		['id' => 123,		'bitrix_id' => '2897', 'sync_id' => 'e64438b2-ca75-4865-8018-f4f85fc0beef',],
		['id' => 124,		'bitrix_id' => '2899', 'sync_id' => 'd451469b-3e8c-46b1-9063-a3affead1c89',],
		['id' => 125,		'bitrix_id' => '2901', 'sync_id' => '1ffd64bc-5f93-42c2-b850-e1ab7f34295b',],
		['id' => 126,		'bitrix_id' => '2949', 'sync_id' => 'e6905a19-b5e8-4f41-9dff-76517a417bdd',],
		['id' => 128,		'bitrix_id' => '2936', 'sync_id' => 'd893ec71-57b6-4f5a-ba65-1d04b39e133b',],
		['id' => 129,		'bitrix_id' => '2931', 'sync_id' => '1b86bc26-2c9b-4d0a-b4cb-9b1cc8b2acdf',],
		['id' => 130,		'bitrix_id' => '2917', 'sync_id' => 'f6d867fc-771c-4198-bb1c-4a5ab60e3f4f',],
		['id' => 132,		'bitrix_id' => '2939', 'sync_id' => 'a1ee8ac2-bc11-4ad8-822b-211a2aa152be',],
		['id' => 133,		'bitrix_id' => '2847', 'sync_id' => '328f5a4b-0352-4076-bd1d-55898719a287',],
		['id' => 134,		'bitrix_id' => '2846', 'sync_id' => 'f1f1d83c-bd23-4184-a684-9a1c6c5da4d3',],
		['id' => 135,		'bitrix_id' => '2845', 'sync_id' => 'a94a173e-4dce-4d48-9d39-4fa8ae2b17d8',],
		['id' => 136,		'bitrix_id' => '2848', 'sync_id' => '6179306f-a07a-492d-aa71-4c688141ea8d',],
		['id' => 137,		'bitrix_id' => '2872', 'sync_id' => '7e722efb-1673-49c4-8279-eb10228bd822',],
		['id' => 138,		'bitrix_id' => '2871', 'sync_id' => '105ce461-670e-445f-9611-1eccf37bc137',],
		['id' => 139,		'bitrix_id' => '2875', 'sync_id' => 'd5156d53-c7ca-4bb9-9dfc-39d74b550a9c',],
		['id' => 142,		'bitrix_id' => '2771', 'sync_id' => '729229e4-e745-438d-9a1d-df265a8d91f3',],
		['id' => 143,		'bitrix_id' => '2801', 'sync_id' => '3434fb47-5ea6-46c2-a736-6a63116944d0',],
		['id' => 144,		'bitrix_id' => '2826', 'sync_id' => 'd4cef96b-1b51-4b5b-9655-0915056410b7',],
		['id' => 145,		'bitrix_id' => '3820', 'sync_id' => '8964aed8-8b95-4f92-9edf-e76daa6bb132',],
		['id' => 146,		'bitrix_id' => '3814', 'sync_id' => '44981316-91bf-448b-a9c7-30271dc090e9',],
		['id' => 147,		'bitrix_id' => '3815', 'sync_id' => 'cdf49f2e-cac7-45fb-8d7f-5e73805ddef0',],
		['id' => 148,		'bitrix_id' => '3816', 'sync_id' => '8e4b1171-8b6b-462d-bbc3-1159cceeee75',],
		['id' => 149,		'bitrix_id' => '2930', 'sync_id' => 'b7c48045-8820-4a04-be0b-69c0371d5e2f',],
		['id' => 150,		'bitrix_id' => '2748', 'sync_id' => '73443f59-d727-4d57-9356-4a8c83200e3a',],
	];

	private $collections = [
		['id' => 1, 	'bitrix_id' => '3806', 'sync_id' => '7b53b74d-8830-43aa-b8dd-16acc4d4f94d', ],
		['id' => 2, 	'bitrix_id' => '3807', 'sync_id' => 'c8ace494-1990-48f3-ae58-537ad4d293b8', ],
		['id' => 3, 	'bitrix_id' => '2699', 'sync_id' => '79013d4a-507e-427e-97e8-2d2b183d647c', ],
		['id' => 3, 	'bitrix_id' => '3817', 'sync_id' => 'ae4faffb-81e8-4443-827a-e7e0ae8e2cc1', ],
		['id' => 4, 	'bitrix_id' => '2697', 'sync_id' => '17219b93-9597-441c-8d57-5a740077ad17', ],
		['id' => 6, 	'bitrix_id' => '2702', 'sync_id' => '74aba2dc-6bfd-459e-8bd3-4e4512c1a4bc', ],
		['id' => 6, 	'bitrix_id' => '2703', 'sync_id' => 'b92f13d4-3e13-4470-a657-4281d2cdcb86', ],
		['id' => 7, 	'bitrix_id' => '2698', 'sync_id' => 'f51a30b0-9964-4d59-b9a3-3773efdf52e0', ],
		['id' => 8, 	'bitrix_id' => '2696', 'sync_id' => 'b593b638-0353-421c-9ab4-6031b81a5f06', ],
		['id' => 9, 	'bitrix_id' => '2718', 'sync_id' => '0a9cbf73-7101-4d65-b3e3-02d0d2ef5a3f', ],
		['id' => 10, 	'bitrix_id' => '2720', 'sync_id' => '87be9ab5-c976-4f6a-a805-5bbaece2c0ed', ],
		['id' => 11, 	'bitrix_id' => '2707', 'sync_id' => '5ac48560-ec70-49d0-a44a-3469dacdd264', ],
		['id' => 12, 	'bitrix_id' => '2704', 'sync_id' => '799f9635-a47d-485d-9637-af77dab02853', ],
		['id' => 13, 	'bitrix_id' => '2715', 'sync_id' => '52538e38-ff28-46db-8ea6-2a78c5b846dc', ],
		['id' => 14, 	'bitrix_id' => '2722', 'sync_id' => 'b8873730-3170-4ee4-b747-f8310e0bd6e2', ],
		['id' => 15, 	'bitrix_id' => '2721', 'sync_id' => 'e33dfc39-dc4c-45ee-bf94-3ec64abd0eff', ],
		['id' => 16, 	'bitrix_id' => '2717', 'sync_id' => 'cffd9d2b-019e-4826-8d6b-71fe184d7113', ],
		['id' => 17, 	'bitrix_id' => '2709', 'sync_id' => 'e099cc3c-2025-4627-ac29-93776ce0a829', ],
		['id' => 18, 	'bitrix_id' => '2713', 'sync_id' => '58e0fbdf-5ace-4bb6-af28-5e80a629b969', ],
		['id' => 19, 	'bitrix_id' => '2700', 'sync_id' => '20c588ca-7f86-4d22-8a8b-827a18ae976a', ],
		['id' => 20, 	'bitrix_id' => '2708', 'sync_id' => '92543488-2e4d-4711-86e9-944fc7c45fb1', ],
		['id' => 21, 	'bitrix_id' => '2714', 'sync_id' => 'ec909c9b-ecc5-460b-8830-87535f48d281', ],
		['id' => 22, 	'bitrix_id' => '2712', 'sync_id' => '1e9bd487-1b9f-4585-b861-f3b3473a1072', ],
		['id' => 25, 	'bitrix_id' => '2909', 'sync_id' => '265e5124-1cc1-4db3-9594-7181fc706eee', ],
		['id' => 26, 	'bitrix_id' => '2911', 'sync_id' => 'c6bb2111-07f0-4cce-bfe2-4aa56ada1dec', ],
		['id' => 27, 	'bitrix_id' => '2906', 'sync_id' => '380761b8-0c11-4bab-a4ad-704d3536bb0d', ],
		['id' => 28, 	'bitrix_id' => '2913', 'sync_id' => 'a098a0cc-1df4-4ddc-b075-7d542795d1ae', ],
		['id' => 29, 	'bitrix_id' => '2904', 'sync_id' => 'e2c36e7e-86c5-4b8c-873a-a14a7b85babd', ],
		['id' => 30, 	'bitrix_id' => '2902', 'sync_id' => 'e66eff74-1a37-4a96-be6b-854e6f9645e3', ],
	];

	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
		$this->execute("ALTER TABLE  {{product_section}} ADD  `bitrix_id` INT NOT NULL COMMENT  'ID который был в 1С-Битрикс' AFTER  `sync_id`;");
		$this->execute("ALTER TABLE  {{product_type}} ADD  `bitrix_id` INT NOT NULL COMMENT  'ID который был в 1С-Битрикс' AFTER  `sync_id`;");
		$this->execute("ALTER TABLE  {{product_collection}} ADD  `bitrix_id` INT NOT NULL COMMENT  'ID который был в 1С-Битрикс' AFTER  `sync_id`;");

		foreach($this->sections as $row)
			Yii::app()->db->createCommand()->update('{{product_section}}', ['bitrix_id' => $row['bitrix_id'], 'sync_id' => $row['sync_id']], 'id = :id', [':id' => $row['id']]);

		foreach($this->types as $row)
			Yii::app()->db->createCommand()->update('{{product_type}}', ['bitrix_id' => $row['bitrix_id'], 'sync_id' => $row['sync_id']], 'id = :id', [':id' => $row['id']]);

		foreach($this->collections as $row)
			Yii::app()->db->createCommand()->update('{{product_collection}}', ['bitrix_id' => $row['bitrix_id'], 'sync_id' => $row['sync_id']], 'id = :id', [':id' => $row['id']]);


		$this->createIndex('idx_product_assignment_partition_id', '{{product_assignment}}', 'partition_id');

		$this->createIndex('idx_product_visible', '{{product}}', 'visible');
		$this->createIndex('idx_product_dump', '{{product}}', 'dump');

		$this->createIndex('idx_product_offer_sync_id', '{{product_offer}}', 'sync_id');
		$this->createIndex('idx_product_offer_product_id', '{{product_offer}}', 'product_id');
		$this->createIndex('idx_product_offer_dump', '{{product_offer}}', 'dump');
		$this->createIndex('idx_product_offer_visible', '{{product_offer}}', 'visible');
	}

	public function safeDown()
	{
		$this->dropIndex('idx_product_assignment_partition_id', '{{product_assignment}}');

		$this->dropIndex('idx_product_visible', '{{product}}');
		$this->dropIndex('idx_product_dump', '{{product}}');

		$this->dropIndex('idx_product_offer', '{{product_offer}}');
		$this->dropIndex('idx_product_offer', '{{product_offer}}');
		$this->dropIndex('idx_product_offer', '{{product_offer}}');
		$this->dropIndex('idx_product_offer', '{{product_offer}}');

		$this->dropColumn('{{product_section}}', 'bitrix_id');
		$this->dropColumn('{{product_type}}', 'bitrix_id');
		$this->dropColumn('{{product_collection}}', 'bitrix_id');
	}
}