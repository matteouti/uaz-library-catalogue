<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PromotionController extends Controller
{


    public function index()
    {
        $promotions = [

            /*[
                'year' => 2026,
                'name' => 'SPARK',
                'stand_for' => ' Strength Passion Aspire Resilience Knowledge',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [


                        ]
                    ],

                ]

            ],*/

            [
                'year' => 2025,
                'name' => 'SHIELD',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]

            ],
            [
                'year' => 2024,
                'name' => 'LION',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2023,
                'name' => 'HEROES',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'SAMUELSON',
                                'last_name' => 'Malalatina Jennyfer',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EDUCATION DES PATIENTS HYPERTENDUS AGES DE 30 ANS ET  PLUS AU CHRR VAKINANKARATRA EN 2023',
                            ],
                            [
                                'first_name' => 'VOLATIANA',
                                'last_name' => 'Céline Veronique',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES FACTEURS DE RISQUES DE L\'AVC AU SERVICE URGENCE AU CENTRE HOSPITALIER VAKINKARATRA EN 2022',
                            ],
                            [
                                'first_name' => 'RAJOELISON',
                                'last_name' => 'Elysa Malalatiana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HYGIENE ALIMENTAIRE DES PERSONNES AGESS DANS LE FOKONTANY ANTANETY 2 VONTOVORONA 2023',
                            ],
                            [
                                'first_name' => 'FITIAMAMPIONONA',
                                'last_name' => 'Lucianna',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SANTE ET SECURITE AU TRAVAIL DES AGENCES DE SANTE AU CHRR VAKINANKARATRA EN 2023',
                            ],
                            [
                                'first_name' => 'RAZANDRINDRASAINA',
                                'last_name' => 'Aimé Stephaniel',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'VIOLENCE CONJUGALE CHEZ L\'ENFANT DANS LE FOKONTANY ANTSAPANIMAHAZO EN 2023',
                            ],
                            [
                                'first_name' => 'HERINTSOANINDRINA',
                                'last_name' => 'Roham Sekhinah',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'EMOTION DES ÉTUDIANTS INFIRMIERS À L\'UNIVERSITÉ ADVENTISTE ZURCHER FACE À LA MORT EN 2023',
                            ],
                            [
                                'first_name' => 'RAMIANDRISOA',
                                'last_name' => 'Esthère',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ROLE INFIRMIER DEVANT L\'ANXIÉTÉ PRÉOPÉRATOIRE DU PATIENT AU SERVICE CHIRURGIE D\'ANTSIRABE EN 2023',
                            ],
                            [
                                'first_name' => 'KANA',
                                'last_name' => 'Salva Garcia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCOMPAGNEMENT DU MOURANT: RÉALITÉ AU CHUJRB EN 2023',
                            ],
                            [
                                'first_name' => 'ANDRIAMPANARIVO',
                                'last_name' => 'Tahina Finaritra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DEPRESSION CHEZ LES JEUNES AGES DE 18 À 24 ANS HOSPITALISES AU CHUJRB EN 2023',
                            ],
                            [
                                'first_name' => 'SERAIZY',
                                'last_name' => 'Oksina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'EDUCATION SEXUELLE CHEZ LES ADOLESCENTS DANS LE FOKONTANY D\'ANTSAPANIMAHAZO EN 2023',
                            ],
                            [
                                'first_name' => 'ANJARALOVANINDRINA',
                                'last_name' => 'Rohan Daniela',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA PREVENTION DE LA DIARRHEE CHEZ LES ENFANTS AU NIVEAU SOCIAL DANS LE FOKONTANY AMBALAVAO',
                            ],
                            [
                                'first_name' => 'ZANATSOA',
                                'last_name' => 'Larsa Esperance',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONVULSION CHEZ L ENFANT AGE MOINS DE 5ANS AU SERVICE PEDIATRIQUE D AMBOHIMIANDRA EN 2022',
                            ],
                            [
                                'first_name' => 'ZALINE',
                                'last_name' => 'Moanadina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INTOXICATION ALIMENTAIRE DANS LA POPULATION AU SERVICE  D URGENCE DU CENTRE HOSPITALIER ANTSIRABE EN 2022',
                            ],
                            [
                                'first_name' => 'DERAZAFY',
                                'last_name' =>'Laurice Corina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ABUS DE DROGUES DES JEUNES DE 15-25 ANS A SAMBAINA GARA EN 2023',
                            ],
                            [
                                'first_name' => 'LYDIA',
                                'last_name' => '',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HYGIENE BUCCO-DENTAIRE CHEZ L ENFANT SCORALISE A L ECOLE PRIMAIRE 6 A 13ANS ANTSAMPANIMAHAZO',
                            ],
                            [
                                'first_name' => 'RAKOTOJAONA',
                                'last_name' => 'Lucienne',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L EDUCATION DANS LA PREVENTION DES PATIENTS DIABETIQUE AU SERVICE ENDOCRINOLOGIE A CHU/JRB EN 2023',
                            ],
                            [
                                'first_name' => 'NALANTOHARIJAONA',
                                'last_name' => 'Mioratiana Clara',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L AUTOMEDICATION DE LA POPULATION DANS LE FOKONTANY MAHATSINJO MIARADIA EN 2023',
                            ],
                            [
                                'first_name' => 'JEAN',
                                'last_name' => 'Prospère',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'IMPORTNACE DE LA PRISE EN CHARGE DES NOUVEAU-NES PREMATURES AU CHRR ANTSIRABE EN 2023',
                            ],
                            [
                                'first_name' => 'RASOAZANATSARA',
                                'last_name' => 'Marie Estelas',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MANIFESTATIONS POST VACCINALES INDESIRABLES DANS LE FOKONTANY ANTSAMPANIMAHAZO EN 2023',
                            ],

                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]

            ],
            [
                'year' => 2022,
                'name' => 'AIGLE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'BEZANDRY',
                                'last_name' => 'Raulice',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TABAGISME CHEZ LES ELEVES DU LYCEE PUBLIQUE AMBOHIBARY SAMBAINA EN 2022',
                            ],

                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2021,
                'name' => 'BRAVE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [
                            [
                                'first_name' => 'RANDRIAMALALA',
                                'last_name' => 'Dieu Donné',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES SACRIFICES DANS LE PENTATEUQUE ET LEUR TYPOLOGIE DU SACRIFICE DE JESUS',
                            ],
                            [
                                'first_name' => 'DANIEL',
                                'last_name' => 'Beurgé',
                                'parcours' => 'Théologie',
                                'memory_title' => 'TERRE PROMISE: TERRE A CONQUERIR OU TERRE ANCESTRALE',
                            ],
                            [
                                'first_name' => 'ANDINANIANTEHERANA',
                                'last_name' => 'Lafatra Maminiaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'VISION ESCHATOLOGIE DU FEU PURFICATEUR DANS L APOCALYPSE 20.14,15',
                            ],
                            [
                                'first_name' => 'TSIATOSIKARIJAONA',
                                'last_name' => 'Andisoa Adani',
                                'parcours' => 'Théologie',
                                'memory_title' => 'PRINCIPES PAULINIENS DE LA RELATION PARENTS ENFANTS SELON EPHESIENS 6.1-4',
                            ],
                            [
                                'first_name' => 'TAFITASOA',
                                'last_name' => 'Léa Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'THEOLOGIE ADVENTISTE SUR DIEU ET LA SOUFFRANCE HUMAINE',
                            ],
                            [
                                'first_name' => 'RAKOTONIRINA',
                                'last_name' => 'Tsilavo Raymond Sylvain',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES TENTATIONS DANS L EVANGILE MATTHIEU 4.1-11',
                            ],
                            [
                                'first_name' => 'ZAFISILY',
                                'last_name' => '',
                                'parcours' => 'Théologie',
                                'memory_title' => 'EVALUATION ET PROPOSITION DE NOUVELLES TECHNIQUES D EVENGELISATION POUR ENFANTS DE 8 A 18 ANS',
                            ],
                            [
                                'first_name' => 'ZAKA',
                                'last_name' => 'Emmanuel',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE MENSONGE DE RAHAB JOSUE 2.2-7 ET LES PRINCIPES BIBLIQUES LIES AU MENSONGE',
                            ],
                            [
                                'first_name' => 'BEKAMISY',
                                'last_name' => 'Xavier',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA DELIVRANCE DANS EXODE 1-15',
                            ],
                            [
                                'first_name' => 'SOLOHARISON',
                                'last_name' => 'Angelo',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE DON DE L ESPRIT DANS ACTES 2.38-39',
                            ],
                            [
                                'first_name' => 'RANDRIAMAMPIONONA',
                                'last_name' => 'Hasinirina Jean Tigana',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE DON DU PASTORAT BASE SUR EPHESIENS 4.11',
                            ],
                            [
                                'first_name' => 'RASOLOFONIRINA',
                                'last_name' => 'd Assise Xavier',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE PLAN DE DIEU REALISE PAR LE PROPHETE OSEE ET SA FEMME COMER DANS OSEE 1.2-3',
                            ],
                            [
                                'first_name' => 'RAFIADANANTSOA',
                                'last_name' => 'Lova Fenohasina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'EVANGELISATION PAR LA SANTE DANS L EGLISE ADVENTISTE DU SEPTIEME JOUR',
                            ],
                            [
                                'first_name' => 'RANDRIAMANO',
                                'last_name' => 'Joelin',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE LIVRE SCELLE D APOCALYPSE 5',
                            ],
                            [
                                'first_name' => 'OLIBAN',
                                'last_name' => '',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA TENTATION DE JESUS DANS MATTHIEU 4.1-11',
                            ],


                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'VITAMANANA',
                                'last_name' => 'Luciane Daniella',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREVENTION DE LA PLAIE DIABETHIQUE CHEZ LES PERSONNES CONSULTANT A L AMADIA ANTSIRABE EN 2021',
                            ],
                            [
                                'first_name' => 'RANJARASOA',
                                'last_name' => 'Victory Edmondia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'STRESS DES PERSONNELS DE SANTE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE VAKINANKARATRA EN 2021',
                            ],
                             [
                                'first_name' => 'RASOAVELOMALALA',
                                'last_name' => 'Minosoa céline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SATISFACTION DES USAGERS AU CENTRE HOSPITALIER DE REFERENCE REGIONAL VAKINANKARATRA EN 2021',
                            ],
                            [
                                'first_name' => 'RASOLOFOTIANA',
                                'last_name' => 'Tsinjosoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MALNUTRITION DES ENFANTS 6 à 59 MOI à ANSTOANTANY EN 2021',
                            ],
                            [
                                'first_name' => 'RAVONIARIMAMONJY',
                                'last_name' => 'Fanomezantsoa Njaratiana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SITUATION D ESCARRE AU SERVICE DE REANIMATION D ANTSIRABE EN 2019',
                            ],
                            [
                                'first_name' => 'RASOANIRINA',
                                'last_name' => 'Marie Yvonne',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RECONNAISSANCE DE REFUS DE SOINS AU VILLAGE AMBOHIMANDROSO DU FOKONTANY FENOMANANA AMBOHIMARINA EN 2021',
                            ],
                            [
                                'first_name' => 'ANDRIAMAMPIADANA',
                                'last_name' => 'Fetra Tiana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HEMODIALYSE AU CENTRE HOSPITALIER UNIVERSITAIRE JOSEPH RASETA DE BEFELATANANA EN 2020: REALITES ET PERPECTIVE',
                            ],
                            [
                                'first_name' => 'RATSIMBAMIALISOA',
                                'last_name' => 'Nasolo',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CELLULITE DENTAIRE CHEZ LES ADULTES AU SERVICE MAXILLO-FACIALE BEFELATANANA EN 2019',
                            ],
                            [
                                'first_name' => 'FANOMEZANTSOA',
                                'last_name' => 'Tantelinirina Anthonia Tinasoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'VACCINATION AU CENTRE DE SANTE DE BASE NIVEAU II ANTSOANTANY EN 2020',
                            ],
                            [
                                'first_name' => 'VITAMANANA',
                                'last_name' => 'Jean Jacques Daniel',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DE RISQUES DE LA CELLULITE BUCCO-DENTAIRE AU COLLEGE FIHOTAZANTSOA ANTSAMPANIMAHAZO 2021',
                            ],
                            [
                                'first_name' => 'ALEXANDRINE RACHIDA',
                                'last_name' => 'Abasse',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONNAISSANCE DES ETUDIANTS NURSING A L UNIVERSITE ADVENTISTE ZURCHER SUR LE VACCIN CONTRE LE COVID-19 EN 2021',
                            ],
                            [
                                'first_name' => 'SITRAKA',
                                'last_name' => 'Narindra Nambininjanahary',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TOXI-INFECTION ALIMENTAIRE COLLECTIVE DANS LE SERVICE URGENCE ANTSIRABE EN 2020-2021',
                            ],
                            [
                                'first_name' => 'SOALAZANIRINA',
                                'last_name' => 'Baholiravaka Jeannine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONNAISSANE DES FEMMES SUR LA PLANIFICATION FAMILIALE DANS LE FOKONTANY AMBONDRONA EN 2021',
                            ],
                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2020,
                'name' => 'LEADERS',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                             [
                                'first_name' => 'RAKOTOZAFY',
                                'last_name' => 'Andriamitsirianala Joaba',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA JUSTIFICATION PAR LA FOI DANS ROMAINS 3.25,26',
                            ],
                            [
                                'first_name' => 'TAHIANJANAHARY',
                                'last_name' => 'Njakatiana Mickael Samuelson',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE JOUR DU SEIGNEUR DANS APOCALYPSE 1.10',
                            ],
                            [
                                'first_name' => 'RANDRIANTSOAVINARIVO',
                                'last_name' => 'Kaleba Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'HERMENEUTIQUE DE JEAN 17.3 BASEE SUR LA SIGNIFICATION DU MOT .......',
                            ],
                            [
                                'first_name' => 'FENITRA',
                                'last_name' => 'Haarivony Narindranjanahary Henintsoa',
                                'parcours' => 'Théologie',
                                'memory_title' => 'HISTOIRE  DE L UNION DE L EGLISE ADVENTISTE DU SEPTIEME JOUR DE L OCEAN INDIEN 1936-1980',
                            ],
                            [
                                'first_name' => 'RATEFINANAHARY',
                                'last_name' => 'Rotsy Oninavalona',
                                'parcours' => 'Théologie',
                                'memory_title' => 'APPLICATION DU BAPTEME APRES L ACTE BAPTISMAL DANS L EGLISE ADVENTISTE DU SEPTIEME JOUR',
                            ],
                            [
                                'first_name' => 'MANAMPIARISOA',
                                'last_name' => 'Tsihoarana Obadia',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ETUDE SYNOPTIQUE DE LA MORT DE JESUS',
                            ],
                            [
                                'first_name' => 'RANDRIAMAMPIANINA',
                                'last_name' => 'Mihaja Tina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'FORMATION MISSIOLOGIQUE DES ENFANTS AU SEIN DE L EGLISE ADVENTISTE DU SEPTIEME JOUR',
                            ],
                            [
                                'first_name' => 'TAHINA',
                                'last_name' => 'Judeona',
                                'parcours' => 'Théologie',
                                'memory_title' => 'THE PRATICE OF BAPTISME BY IMMERSION: A HISTORICAL PERSPECTIVE FROM THE APOSTOLIC PERIOD TO THIS DAY',
                            ],
                            [
                                'first_name' => 'TOVOARIMINO',
                                'last_name' => 'Dera Arson',
                                'parcours' => 'Théologie',
                                'memory_title' => 'BABYLONE DANS APOCALYPSE 18',
                            ],
                            [
                                'first_name' => 'MAROLAHY',
                                'last_name' => 'Fabrice',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE CANON DE L ANCIEN TESTAMENT',
                            ],
                            [
                                'first_name' => 'HARINANAHARY',
                                'last_name' => 'Tsitohaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA POSITION ADVENTISTE SUR LA DIFFERENCE DE REGION DANS LE MARIAGE',
                            ],
                            [
                                'first_name' => 'FAHAMANANA',
                                'last_name' => 'William',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA COMPILATION DU CANON DU NOUVEAU TESTAMENT',
                            ],
                            [
                                'first_name' => 'RIJANIRINA',
                                'last_name' => 'Maminiaina Denis Hasina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA PETITE CORNE DE DANIEL 7',
                            ],
                            [
                                'first_name' => 'RAOTONDRAMANANA',
                                'last_name' => 'Fitia Nomena',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EVOLUTION DE LA PAQUE DANS L HISTOIRE',
                            ],
                            [
                                'first_name' => 'RABIORISON',
                                'last_name' => 'Nomenjanahary Jean Riault',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA GUERISON DES DEMONIAQUES DANS L EVANGILE DE MARC ET SES IMPLICATIONS',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2019,
                'name' => 'SMART',
                'stand_for' => ' Strength Passion Aspire Resilience Knowledge',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [
                            [
                                'first_name' => 'RAJAONARIVELO',
                                'last_name' => 'Mandresy Andrey Fils',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'CONCEPTION D UNE APLICATION MOBILE SUR ANDROID - Doc Application',
                            ],
                            [
                                'first_name' => 'RAKOTONOELINA',
                                'last_name' => 'Andrianantenaina Emilien',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'CONCEPTION ET REALISATION D`UN JEU A CHOIX MULTIPLES ANDROID',
                            ],
                             [
                                'first_name' => 'Mattéouti',
                                'last_name' => 'Lala Bruno Mattéouti jediael',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'MODELISATION ET CONCEPTION D`UNE APPLICATION WEB POUR LA GESTION FINANCIERE DE L`ETABLISSEMENT LPAJR',
                            ],
                            [
                                'first_name' => 'ANDRIAMIHARINAJA',
                                'last_name' => 'Iavontsoa Robelien',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'CONCEPTION ET REALISATION D UN JEU DE REFLEXION ENIGME',
                            ],
                            [
                                'first_name' => 'MAMIHARISOA',
                                'last_name' => 'Naomy Mickaelle',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'CONCEPTION D UNE APPLICATION POUR LE DEPARTEMENT DE LA TRESORERIE ET DE LA SECRETARIAT DE L EGLISE',
                            ],
                            [
                                'first_name' => 'RANAIVOARIMANANA',
                                'last_name' => 'James Charlin',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'UNE APPLICATION DE GESTION DES CENTRES DE DETENTION: CAS DE MADAGASCAR',
                            ],






                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'RANDRIATIANA',
                                'last_name' => 'Herintsoa',
                                'parcours' => 'Théologie',
                                'memory_title' => 'PORTER LE CADAVRE DES MORTS A L EGLISE',
                            ],
                            [
                                'first_name' => 'ANDIAMOLANIAINATSIORY',
                                'last_name' => 'Maminandrasana Josua',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE JUGEMENT DANS LE MESSAGE DU PREMIER ANGE D APOCALYPSE 14.6-7',
                            ],
                            [
                                'first_name' => 'RASODY',
                                'last_name' => 'Harinirina Solofoniaina Omega',
                                'parcours' => 'Théologie',
                                'memory_title' => 'SIMILITUDE DE L HOMME A DIEU DANS GENESE 3.22',
                            ],
                            [
                                'first_name' => 'RATSIEFA',
                                'last_name' => 'Willy Bronko',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EVOLUTION HISTORIQUE DE LA RELATION CHRISTOLOGIE SOTERIOLOGIE',
                            ],
                            [
                                'first_name' => 'RASOLOFONIRINA',
                                'last_name' => 'Tojoniaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA REACREATION POST MILLENIALE DE LA NOUVELLE TERRE',
                            ],
                            [
                                'first_name' => 'NOMENJANAHARY',
                                'last_name' => 'Roger Francky',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ETUDE SYNOPTIQUE DU MINISTERE DE JEAN BAPTISTE DANS LES QUATRE EVANGILES',
                            ],
                            [
                                'first_name' => 'RAZAKATIANJANAHARY',
                                'last_name' => 'Ely Marcelin',
                                'parcours' => 'Théologie',
                                'memory_title' => 'THE MANIFESTATION OF THE HOLY SPIRIT IN THE BOOK OF ACTS',
                            ],
                            [
                                'first_name' => 'RAMBININTSOA',
                                'last_name' => 'Georges',
                                'parcours' => 'Théologie',
                                'memory_title' => 'CONCEPT DE LA SOUFFRANCE CHRETIENNE DANS LA PREMIERE EPITRE DE PIERRE',
                            ],
                            [
                                'first_name' => 'RAZAFINDRANAIVO',
                                'last_name' => 'Hasina Sambatra Nirina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L HISTOIRE DE NOEL DANS LE MONDE CHRETIEN',
                            ],
                            [
                                'first_name' => 'RANDRIANASAINA',
                                'last_name' => 'Nombonanasoa Jerison Ordon',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L ASSISTANCE SPRIRITUELLE AU FOYER DU NOUVEAU PASTEUR A MADAGASCAR',
                            ],
                            [
                                'first_name' => 'RAZAFINDRAFAHO',
                                'last_name' => 'Flérissé',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE SABBAT APOSTOLOLIQUE ET LE DIMANCHE DU PREMIER AU QUATRIEME SIECLE',
                            ],
                            [
                                'first_name' => 'TODISOA',
                                'last_name' => 'Elizara',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE REMPLACEMENT DU SABBAT PAR LE JOUR DU SEIGNEUR',
                            ],
                            [
                                'first_name' => 'RAZANADRAINY',
                                'last_name' => 'Leon Childéric',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA SYMBOLIQUE DES OEUVRES DANS JACQUES 2.14-28',
                            ],
                            [
                                'first_name' => 'RANDRIAMIHASIMBOLA',
                                'last_name' => 'Toky',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EPREUVE DU CHRETIENS DANS JACQUES 1.2-4',
                            ],
                            [
                                'first_name' => 'ANDRIANJAFIMBELOARIJAONA',
                                'last_name' => 'Malalasoa Daniel',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA CONCLUSION DE L EVANGILE DE MARC',
                            ],
                            [
                                'first_name' => 'SOLOFOSON',
                                'last_name' => 'Zex Pizzani',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L ORDONNANCE DU MEURTRE DANS LE PENTATEUQUE',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'VOLATIANA',
                                'last_name' => 'Synthia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MOTIVATION AU TRAVAIL AU CENTRE HOSPITALIER UNIVERSITAIRE JOSEPH RASETA BEFELATANANA EN 2019',
                            ],
                            [
                                'first_name' => 'RAKOTONIALA',
                                'last_name' => 'Anjarasoafifaliana Joceline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SANTE BUCCO-DENTAIRE AU LYCEE SAINT JOSEPH ANTSAMPANIMAHAZO EN 2019',
                            ],
                            [
                                'first_name' => 'RAONIARISALAMA',
                                'last_name' => 'Bertania',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MESURE DE LA SATISFACTION ALIMENTAIRE DE INTERNES A L UNIVERSITE ADVENTISTE ZURCHER EN 2019',
                            ],
                            [
                                'first_name' => 'ZALIFA',
                                'last_name' => 'Olancine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'STRESS AU TRAVAIL AU CENTRE HOSPITALIER UNIVERSITAIRE JOSEPH RASETA BEFELATANANA EN 2018',
                            ],
                            [
                                'first_name' => 'ANDRIAMITANTSOA',
                                'last_name' => 'Finaritra Omega',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRATIQUE D AUTOMEDICATION AU FOKONTANY AMBOHITRINIMERINA ANDOLOFOTSY EN 2019',
                            ],
                            [
                                'first_name' => 'RAHERIARIVELO',
                                'last_name' => 'Fiononantsoa Bakolitiana Adéline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SATISFACTION DES PRESTATAIRES DU CSB II ANSTOATANY EN 2018',
                            ],
                            [
                                'first_name' => 'VONJY',
                                'last_name' => 'Hanitra Alice',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'UTILISATION DE LA VACCINATION AU CENTRE DE SANTE DE BASE NIVEAU II D ALAKAMISI ANATIVATO EN 2019',
                            ],
                            [
                                'first_name' => 'ANDRIAMASIARIVONY',
                                'last_name' => 'Manatsalama Antsasoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES MAUVAISES HYGIENE DE VIE DES DIABETIQUES AU CENTRE HOSPITALIER UNIVERSITAIRE JOSEPH RASETA A BEFELATANANA EN 2019',
                            ],
                            [
                                'first_name' => 'PHILEMON',
                                'last_name' => 'Randria Justin',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCEUIL DES PATIENTS AU CENTRE HOSPITALIER DE REFERENCE REGIONNALE DE VAKINANKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'ZALIFA',
                                'last_name' => 'Randria Justin',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCEUIL DES PATIENTS AU CENTRE HOSPITALIER DE REFERENCE REGIONNALE DE VAKINANKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'RABEMANANJARA',
                                'last_name' => 'Randrianirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANT L ACCIDENT VASCULAIRE CEREBRAL CHEZ LES HOMMES HYPERTENDUS AU CHU FIANARANTSOA E 2018',
                            ],
                            [
                                'first_name' => 'RAZAIARISOA',
                                'last_name' => 'Georgette Franckline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SANTE DES ETUDIANT A L UNIVERSITE ADVENTISTE ZURCHER EN 2019',
                            ],
                             [
                                'first_name' => 'RAZANAMALALA',
                                'last_name' => 'Zoly',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'DEPISTAGE DU CANCER DU COL AU CENTRE DE SANTE DE BASE II D\'ANTSIRIRIBE EN 2019',
                            ],
                            [
                                'first_name' => 'RAJAONARIVELO',
                                'last_name' => 'Auris Cynthia',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'DECHIRURE PERINEALE AU CENTRE DE SANTE DE BASE NIVEAU II D\'AMBOHIMANDROSO EN 2018',
                            ],
                            [
                                'first_name' => 'RAZAFIMAHATRATRA',
                                'last_name' => 'Lalanampoina Jeannie Suzette',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ACCOUCHEMENT PREMATURE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE VAKINAKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'ANDRIANARISOA',
                                'last_name' => 'Aina Manitra Malala',
                                'parcours' => 'SAGE FEMME',
                                'memory_title' => 'VACCIN ANTITETANIQUE CHEZ LES FEMMES ENCEINTES AU CSB II DE MANDRIAKENIHENY EN 2019',
                            ],
                            [
                                'first_name' => 'MALALANIRINA',
                                'last_name' => 'Zafimahery Mampisaina Michelle',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CONSULTATION PRENATALE AU CENTRE DE SANTE DE BASE NIVEAU DEUX BETAFO EN 2019',
                            ],
                            [
                                'first_name' => 'ZAZARANIAINA',
                                'last_name' => 'Zafisoa Sabatinie Gabrielle',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'MALNUTRITION CHEZ LES FEMMES ENCEINTES AU CENTRE SANTE DE BASE NIVEAU II MANDREKENIHENY EN 2019',
                            ],
                            [
                                'first_name' => 'GLADICES',
                                'last_name' => 'Nasolo Francine',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'TABAGISME CHEZ LES FEMMES ENCEINTES AU FOKONTANY AMBOHIBARY EN 2019',
                            ],
                            [
                                'first_name' => 'RAZAFIMAHABE',
                                'last_name' => 'Fleur Juvée Linah',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'HEMORRAGIE DE LA DELIVRANCE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE ANTSIRABE EN 2018',
                            ],
                            [
                                'first_name' => 'RASOARIMALALA',
                                'last_name' => 'Rosette Yvonne',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'FAIBLE POIDS DE NAISSANCE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE DE VAKINAKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'RAHARINIRIANA',
                                'last_name' => 'Sitraka Malala Lilia Joël',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'GROSSESSE RAPPROCHEE AU CENTRE DE SANTE DE BASE ANDRANOMANELATRA EN 2019',
                            ],
                            [
                                'first_name' => 'ANDRIAMBOLOLONIRINA',
                                'last_name' => 'Andonantenaina Martinia',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'FACTEURS DE RISQUES DE LA GROSSESSE PRECOCE AU CSB II AMBALAVATO EN 2018-2019',
                            ],
                            [
                                'first_name' => 'VOLOLOTIANA',
                                'last_name' => 'Tolotra Harimanantsoa',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'MULTIPARITE OBSERVEES AU CENTRE DE SANTE DE BASE ANDRANOMANELATRA EN 2018',
                            ],
                            [
                                'first_name' => 'ODILE',
                                'last_name' => 'Flugerie Anithée',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'FACTEURS LIES AU PHENOMENE MERES-FILLES AU FOKONTANY AMBALAMANASY TOAMASINA II EN 2014-2019',
                            ],
                             [
                                'first_name' => 'ANDRIATIANA',
                                'last_name' => 'Jinnia Odile Marceline',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CONTRACEPTIVE INJECTABLE AU CENTRE DE SANTE DE BASE D\'ANTSOATANY EN 2019',
                            ],



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]

            ],
            [
                'year' => 2018,
                'name' => 'TRIOMPHE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [

                             [
                                'first_name' => 'SOATOMBO',
                                'last_name' => 'Marie Elienne',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'APPLICATION POUR UNE GESTION D\'UN SYSTEME D\'INFORMATION D\'UNE PHARMACIE',
                            ],
                            [
                                'first_name' => 'NJAKARANTA',
                                'last_name' => 'Serano Noordine',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET REALISATION D\'UNE APPLICATION DE GESTION DE COMMERCE D\'UNE BOUTIQUE INFORMATIQUE',
                            ],
                            [
                                'first_name' => 'RAMANANKASINA',
                                'last_name' => 'Onjaniaina',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'REALICATION ET CONCEPTION D\'UNE APPLICATION DE GESTION DE CIRCULATION DES MATERIELS AUS EIN DE LA D.R.S.P VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RABEMAHATRATRA',
                                'last_name' => 'AlainPascal',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET REALISATION D\'UNE APPLICATION DE GESTION D\'UNE AGENCE DE VOYAGE',
                            ],
                            [
                                'first_name' => 'RAHARISON',
                                'last_name' => 'Lala Bievenue',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DEVELOPPEMENT D\'UNE APPLICATION DE GESTION DE RESSOURCES HUMAINES "C.D.A" ',
                            ],

                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'LEHONARY',
                                'last_name' => 'Dadone',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L\'IMMERSION DU BAPTEME COMME UN SYMBOLE DE LA MORT DU CHRIST',
                            ],
                             [
                                'first_name' => 'ANDIAMITANTSOA',
                                'last_name' => 'Mahaisahy Sambatra Jocelyn',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES DONS DU SAINT ESPRIT DANS 1 CORINTHIENS 12',
                            ],
                            [
                                'first_name' => 'RABARISON',
                                'last_name' => 'Solofoniaina Miandry Fanantenana Finaritra',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA DISCIPLINE ECCLESIASTIQUE AU SEIN DE L EGLISE ADVENTISTE DU SEPTIEME JOUR',
                            ],
                            [
                                'first_name' => 'ROMARIC',
                                'last_name' => 'Jaomiary',
                                'parcours' => 'Théologie',
                                'memory_title' => 'CONCEPT ADVENTISTE BAPTEME PAR IMMERSION',
                            ],
                            [
                                'first_name' => 'MAHAZARA',
                                'last_name' => 'Donah',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA LIMITE DE LA PATIENCE DE DIEU DANS 1 PIERRE 3:20',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'FANILINA',
                                'last_name' => 'Feno Fanambinana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TABAGISME CHEW LES JEUNES DU FOKONTANY D ANTSAMPANIMAHAZO EN 2018',
                            ],
                            [
                                'first_name' => 'RAFARAHARILALA',
                                'last_name' => 'Irène',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'REFUS DE VACCINATION ANTI-POLIOMYELITE PAR LES PARENTS A AMBATOFINANDRAHANA EN 2018',
                            ],
                            [
                                'first_name' => 'RASOANIRINA',
                                'last_name' => 'Joelle',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CAUSALITE DE L\'EMERGENCE DE LA TUBERCULOSE PULMONAIRE AU CHRR ANTSIRABE EN 2017',
                            ],
                            [
                                'first_name' => 'SAMBATRA',
                                'last_name' => 'Jasara',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PARTENARIAT DE SOINS AVEC LES ACCOMPAGNANTS AU CENTRE HOSPITALIER DE REFERENCE REGIONAL VAKINANKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'RAVANONJANAHARY',
                                'last_name' => 'Narindra Michela',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCIDENTS DE LA CIRCULATION AUX URGENCES DU CENTRE HOSPITALIERE DE REFERENCE REGIONAL VAKINANKARATRA EN 2017',
                            ],
                            [
                                'first_name' => 'NOMENJANAHARY',
                                'last_name' => 'Zo Clémencia Valentine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INTERET DES SOINS INFIRMIERS A DOMICILE POUR LES PERSONNES AGEES AU FOKONTANY ANTSIMONTSENA ANTSIRABE EN 2018',
                            ],
                            [
                                'first_name' => 'IMIARINA',
                                'last_name' => 'Davidson',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANT DU PALUDISME AU CENTRE DE SANTE DE BASE DE VOHITRARIVO EN 2018',
                            ],
                            [
                                'first_name' => 'NAVELO',
                                'last_name' => 'Jean Delucien',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RHINOPHARYNGITE CHEZ LES ENFANTS ADMIS AU SERVICE PEDIATRIE DU CENTRE HOSPITALIER JOSEPH RASETA BEFELATANANA EN 2017',
                            ],
                            [
                                'first_name' => 'ZAFITIANA',
                                'last_name' => 'Marie Olina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRISE EN CHARGE DES ASTHMATIQUES AU SERVICE PEDIATRIQUE D\'AMBOHIMIANDRA EN 2016',
                            ],
                            [
                                'first_name' => 'NJATOARIVONY FENOMALALA',
                                'last_name' => 'Jemima',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ESCARRE AU SERVICE DE REANIMATION DE L\'HOPITAL JOSEPH RASETA BEFELATANANA EN 2016',
                            ],
                             [
                                'first_name' => 'FALISOA',
                                'last_name' => 'Marie Dalianah',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'AUTOMEDICATION CHEZ LES ADULTES DANS LE FOKONTANY ANTSAPANIMAHAZO EN 2018',
                            ],
                            [
                                'first_name' => 'ANDRIAMANAMPISOA',
                                'last_name' => 'Lala Arifenitra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PERCEPTION DES PATIENTS SUR LA QUALITE DE SOINS A L HOPITAL AMBOSITRA EN 2018',
                            ],
                            [
                                'first_name' => 'ANDRIAMAHATODY',
                                'last_name' => 'Fanomezantsoa Sandra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EFFECTIVITE DU PLAN DE SOINS AU CENTRE HOSPITALIER DE REFERENCE REGIONAL VAKINAKARATRA EN 2018',
                            ],
                            [
                                'first_name' => 'ZARAMANASOA',
                                'last_name' => 'Fils Aimé',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'AMIBIASE AU SERVICE MEDECINE CENTRE HOSPITALIER DE REFERENCE REGIONAL AMORON I MANIA EN 2017',
                            ],
                            [
                                'first_name' => 'RAZANAMALALA',
                                'last_name' => 'Cylvie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'REGIME ALIMENTAIRE VEGETARIEN A L UAZ EN 2018',
                            ],
                            [
                                'first_name' => 'RAOELISON ',
                                'last_name' => 'Rolin Didier',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATION DE L HYPERTENSION ARTERIELLE AU CHRR DU VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RAHARIMAHEFA HARIJAONANDRAINA',
                                'last_name' => 'Joséa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ETAT DE CHOC HYPOVOLEMIQUE AUX URGENCES DU CENTRE HOSPITALIER DE REFERENCE REGIONALE VAKINANKARATRA EN 2017',
                            ],
                            [
                                'first_name' => 'FENOARY',
                                'last_name' => 'Jean Pierre',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HEMORRAGIE DIGESTIVE HAUTE AU CHRR AMBOSITRA EN 2017',
                            ],
                            [
                                'first_name' => 'TARMINE',
                                'last_name' => 'Francisca Fisellene',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FIEVRE TYPHOIDE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL AMORON I MANIA EN 2017',
                            ],
                            [
                                'first_name' => 'SOAMAMINIAINA',
                                'last_name' => 'Olinka',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ECLAMPSIE VUE AU CENTRE HOSPOTALIER DE REFERENCE REGIONAL AMORON I MANIA EN 2016-2017',
                            ],
                            [
                                'first_name' => 'FIONONANTSOA',
                                'last_name' => 'Noroniaina',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CONSULTATION POST NATALE AU CENTRE DE SANTE DE BASE NIVEAU II D ANDRIAMBILANY EN 2018',
                            ],
                            [
                                'first_name' => 'VANOMILA',
                                'last_name' => 'Aristide Jansmain',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PALUDISME GRAVE CHEZ LES ADULTES AU CENTRE HOSPITALIER REFERENCE REGIONALE AMORON I MANIA ANEE 2017',
                            ],
                            [
                                'first_name' => 'BETOKOTANY',
                                'last_name' => 'Voary',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'PRATIQUE DU RAPPORT SEXUEL CHEZ LES ADOLESCENTS AU FOKOTANY AMPATAKANA MORAMANGA EN 2018',
                            ],
                            [
                                'first_name' => 'ROBIA',
                                'last_name' => 'Farasoa Nestorine',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ACCHOUCHEMENT A DOMICILE AU FOKONTANY D ANDOHARIANA AMBODIRIANA EN 2018',
                            ],
                            [
                                'first_name' => 'NARINDRA',
                                'last_name' => 'Ella',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'FACTEURS DETERMINATEURS DE LA MORTALITE MATERNELLE AU CHRR AMORON I MANIA EN 2013-2017',
                            ],
                            [
                                'first_name' => 'VELONANGATAHANA',
                                'last_name' => 'Lydia Nomentsoa',
                                'parcours' => 'SAGE FEMME',
                                'memory_title' => 'STRESS  DES MERES DES ENFANTS MALADES OBSERVES A L HOPITAL JOSEPH RASETA BEFELATANANA EN 2018',
                            ],
                            [
                                'first_name' => 'FENO',
                                'last_name' => 'Marie Léa',
                                'parcours' => 'SAGE FEMME',
                                'memory_title' => 'ROLES DE SAGE FEMMES FACE AU TABAGISME CHEZ LES FEMMES ENCEINTES A AMBOHIBARY EN 2018',
                            ],
                            [
                                'first_name' => 'RAMILISON',
                                'last_name' => 'Lovanirina Virginie',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'QUALITE DE LA TENUE DU PARTOGRAMME AU CSB II AMBALAVATO EN 2017',
                            ],
                            [
                                'first_name' => 'MIREILLE',
                                'last_name' => 'Soa Andriamahefa',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ACCOUCHEMENT ASSISTE AU CENTRE DE SANTE DE BASE NIVEAU II D ANTANIMASAKA',
                            ],
                            [
                                'first_name' => 'RAMASIMAHAIERA',
                                'last_name' => 'Marie Zoelina',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'AVORTEMENT SPONTANE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE ANTSIRABE EN 2018',
                            ],
                            [
                                'first_name' => 'IVONJIARIFIDY',
                                'last_name' => 'Salohy',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ALLAITEMENT MATERNEL EXCULSIF AU CENTRE DE SANTE DE BASE NIVEAU 2 AMPITATAFIKA EN 2018',
                            ],
                            [
                                'first_name' => 'RAVELOMANANTSOA',
                                'last_name' => 'Sarah Fine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES SOINS PRE OPERATOIRES AU CHRR VAKINANKARATRA D\'ANTSIRABE EN 2018',
                            ],
                            [
                                'first_name' => 'RAHANTASOA',
                                'last_name' => 'Prisca',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONVULSION FEBRILE DES ENFANTS ADMIS AU SERVICE PEDIATRIQUE D\'AMBOMIHANDRA EN 2017',
                            ],
                            [
                                'first_name' => 'MAMINIAINA',
                                'last_name' => 'Lantonirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SOIN RELATIONNEL ET SATISFACTION DES USAGES DU CENTRE HOSPITALIER DE REFERENCE REGIONAL VAKINANKARATRA EN 2018',
                            ],


                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2017,
                'name' => 'WISE',
                'stand_for' => 'Work Intelligently To Spark On The Earth',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [

                            [
                                'first_name' => 'ANDRIANOMENJANAHARY',
                                'last_name' => 'Ladina Sedera',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DEVELOPPEMENT D\'UNE APPLICATION D\'UN ETABLISSEMENT "SO À VIE"',
                            ],
                            [
                                'first_name' => 'RABERANTO',
                                'last_name' => 'Eric',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'ANALYSE ET CONCEPTION D\'UN SYSTEME DE GESTION D\'HOTEL',
                            ],
                            [
                                'first_name' => 'ANDRIAMANJATO',
                                'last_name' => 'zZoniaina Harena Fanantenana',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DEVELOPPEMENT D\'UNE APPLICATION DE GESTION DE RESRVATION EN-LIGNE POUR COTISSE TRANSPORT',
                            ],
                            [
                                'first_name' => 'MBOLAFITAHININAHARISOA',
                                'last_name' => '',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'AMELORISATION ELECTRONIQUE DE LA SECURISATION ET DE LA RESOURCE U=HUMAINE POUR L\'UNIVERSITE ADVENTISTE ZURCHER',
                            ],
                            [
                                'first_name' => 'HASITIANA',
                                'last_name' => 'Myria Joséa',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'SYSTEME DE GESTION D\'UN DISTRICT D\'EGLISE ADVENTISTE "CAS DE MANAKARA"',
                            ],
                            [
                                'first_name' => 'ANDRIAMIHAINGO',
                                'last_name' => 'Tojo L.',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'GESTION DE L\'INTERNAT DE L\'UNIVERSITE ADVENTISTE ZURCHER',
                            ],
                            [
                                'first_name' => 'RANDIANOMENJANAHARY',
                                'last_name' => 'Hasiniaina Liantsoa',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'GESTION DE LOCATION MAISON',
                            ],
                            [
                                'first_name' => 'KALOVAVY',
                                'last_name' => 'Jean Baptiste',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'GESTION DE RESTAURANT',
                            ],
                            [
                                'first_name' => 'RANAIVOMANANA',
                                'last_name' => 'Mandimbisoa Toussaint',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DE SYSTEME DE POINT DE VENTE ESTIMATEUR',
                            ],

                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [
                            [
                                'first_name' => 'RANDRIAMALALA',
                                'last_name' => 'Arsène',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'PROJET DE PRODUCTION ET VENTE DE CONFITURE D\'ANANA-AMBATOLAMPY',
                            ],

                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'RAFANOMEZANTSOA',
                                'last_name' => 'Arofenitriniaina Celestin',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE MOMENT DU RETOUR DE CHRIST',
                            ],
                            [
                                'first_name' => 'RASOLOFOJAONA',
                                'last_name' => 'Romain',
                                'parcours' => 'Théologie',
                                'memory_title' => 'STATISTICAL EVALUATION OF THE CENTRAL MALAGASY CONFERENCE AND THE REASON WHY MEMBRES ARE LEAVING THE CHURCHES',
                            ],


                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'RAMILIARISOA',
                                'last_name' => 'Jedidia',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'FACTEURS INFLUENÇANT LE CHOIX DU LIEU D ACCOUCHEMENT DANS LE FOKONTANY DE TSINJORANO EN 2016',
                            ],
                            [
                                'first_name' => 'ZARAMANASOA',
                                'last_name' => 'Solonirina Eunice',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'COMPLICATIONS DE L AVORTEMENT AU CENTRE HOSPITALIER DE REFERENCE DE DISTRICT D AMBATOLAMPY EN 2015-2016',
                            ],
                            [
                                'first_name' => 'RAHARIMISAINA',
                                'last_name' => 'Irakanantenaina Mampionona',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'IRREGULARITE EN CONSULTATION PRENATALE AU CSBII VINANKARENA EN 2017',
                            ],
                            [
                                'first_name' => 'LOVATIANA',
                                'last_name' => 'Malala Amela',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'MULTIPARITE AU CENTRE DE CSB II MAHAIZA EN 2017',
                            ],
                            [
                                'first_name' => 'MAHERISOA',
                                'last_name' => 'Cynthina',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CONVICTION DES FEMMES A L IMPLANON AU CSB II ANDRIAMBILANY EN 2016 ET 2017',
                            ],
                            [
                                'first_name' => 'LOVA HERIMIORA',
                                'last_name' => 'Iony Claudia',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'IMPORTANCE DE L ALLAITEMENT MATERNEL EXCLUSIF AU CSB II ANTANIMANDRY EN 2017',
                            ],
                            [
                                'first_name' => 'RADERA RAMINO',
                                'last_name' => 'Fanambinana Anita Maryame',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'EDUCATION SANITAIRE DU CSB II D ANTSOATANY EN 2017',
                            ],
                            [
                                'first_name' => 'BAKOMALALA',
                                'last_name' => 'Diamondra Rahelinirina',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'UTILISATION IRREGULIERE DU PARTOGRAMME AU SERVICE MATERNITE DU CHRR ANTSIRABE EN 2016',
                            ],
                             [
                                'first_name' => 'RASOANIAINA',
                                'last_name' => 'Olga',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'AORTEMENT SPONTANE DE LA FEMME AU SERVICE MATERNITE DU CHRD AMBATOLAMPY EN 2016',
                            ],
                             [
                                'first_name' => 'RAVAOMALALA',
                                'last_name' => 'Nanya',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'PREMIERE CONSULTATION PRE-NATALE TARDIVE AU CENTRE DE SANTE DE BASE NIVEAU II D AMBEROBE EN 2017',
                            ],
                            [
                                'first_name' => 'RASOARIMALALA',
                                'last_name' => 'Felistine',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CAUSES DE LA GROSSESSE NON DESIREE CHEZ LES ADOLESCENTES AU LYCEE BETAFO EN 2017',
                            ],
                            [
                                'first_name' => 'RAOHANITRA',
                                'last_name' => 'Fenofivoaraniherinjanahary',
                                'parcours' => 'SAGE FEMME',
                                'memory_title' => 'ACCOUCHEMENT A DOMICILE DANS LA COMMUNE ANDIANA AMOSITRA EN 2016',
                            ],
                            [
                                'first_name' => 'RAZAFINDRANAIVO',
                                'last_name' => 'Tombotiana Fanambinantsoa',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'ATTITUDE DES HOMMES FACE A LA PLANIFICATION FAMILIALE DANS LE FOKONTANY ANDRANOMAFANA BETAFO EN 2017',
                            ],
                            [
                                'first_name' => 'RAHASIMALALA',
                                'last_name' => 'Ceintia',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CONNAISSANCES DES ADOLESCENTES SUR LA GROSSESSE PRECOCE AU LYCEE FARATSIHO EN 2017',
                            ],
                            [
                                'first_name' => 'HERITIANA',
                                'last_name' => 'Nomenjanahary Anjarasoa Florence',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'CAS REFERES DES ACCOCHEMENTS DYSTOCIQUES AU SERVICE DE MATERNITE DU CHRR ANTSIRABE EN 2016',
                            ],
                            [
                                'first_name' => 'SAHOLINIRIANA',
                                'last_name' => 'Marie Léonie',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'TOXICOMANIE DES FEMMES ENCEINTES AU CSB II MAHAIZA EN MARS 2017',
                            ],
                            [
                                'first_name' => 'RAKOTOSON',
                                'last_name' => 'Herivao Natacha',
                                'parcours' => 'SAGE FEMME',
                                'memory_title' => 'HEMORRAGIE DU POSTPARTUM IMMEDIAT AU CHRR D AMORON I MANIA EN 2016',
                            ],
                            [
                                'first_name' => 'RAHOLIARISOA',
                                'last_name' => 'Haingomalala',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'PLACENTA PRAEVIA AU CENTRE HOSPITALIER DE REFERENCE DE DISTRICT D AMBATOLAMPY EN 2016',
                            ],
                            [
                                'first_name' => 'RABEHARIVELO',
                                'last_name' => 'Henintsoa Amédya Prisca',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'IMPACT DU PROGRAMME D APPUI A LA SANTE MERE-ENFANT AU CSB II MANAZARY',
                            ],
                              [
                                'first_name' => 'RAZAKANDRAIBE',
                                'last_name' => 'Bao Heninstoa Diana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HUMOUR EN REALTION DE SOINS AU SERVICE RHUMATOLOGIE-DERMATOLOGIE DE L\'HOPITAL JOSEPH RASETA BEFELATANANA',
                            ],
                            [
                                'first_name' => 'TODIVAVY',
                                'last_name' => 'Razanatsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TAUX ELEVE DE LA BILHARZIOSE DU CHRR D\'AMORON\'I MANIA EN 2016',
                            ],
                            [
                                'first_name' => 'RASOLO',
                                'last_name' => 'Jean Vinci',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INSOMNIE VU AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DE VAKINANAKARATRA EN 2017',
                            ],
                            [
                                'first_name' => 'RAZAFIMBONA',
                                'last_name' => 'Marie Hortense Antonela',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ENCADREMENT DES ETUDIANTS INFIRMIERS ET SAGE-FEMMES AU CHRR DE V EN 2017',
                            ],
                            [
                                'first_name' => 'MAMPITASOA',
                                'last_name' => 'Tia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SERVAGE ALCOOLIQUE DES MEMBRES VOKOVOKOMANGA DE L\'EGLISE ARIVONIMAMO EN 2016',
                            ],
                            [
                                'first_name' => 'RALAIMASINANDRO',
                                'last_name' => 'Caïed',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DE RISQUE LIES A LA COMPLICATION DE L\'HTA A L\'HOPITAL ANTSIRABE EN 2016',
                            ],
                            [
                                'first_name' => 'MESMIN',
                                'last_name' => 'Vatandrainy Robson',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FIEVRE TYPHOIDE: AUGEMENTATION DE CAS TRAITE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL AMBOSITRA EN 2016',
                            ],
                            [
                                'first_name' => 'LISIMAMPIONON',
                                'last_name' => 'Estelle Monikà',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA COMMUNICATION AU COEUR DE LA PEDIATRIE AU CHRR DU VAKINANKARATRA EN 2017',
                            ],
                            [
                                'first_name' => 'RABENASY',
                                'last_name' => 'Nindiova Christolin',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA GASTROENTERIE AIGUE CHEZ L\'ENFANT AU CHRR ANTSIRABE EN 2017',
                            ],
                            [
                                'first_name' => 'KALOZANDRY',
                                'last_name' => 'Josephine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SPASMOPHILE AU SERVICE D\'URGENCE DU CENTRE HOSPITALIER DU REFERENCE REGIONAL DE VAKINANKARATRA EN 2016',
                            ],
                            [
                                'first_name' => 'RAMBOLAHARIMANANA',
                                'last_name' => 'Sidocique',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ASTHME AIGU GRAVE CHEZ L\'ADULTE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL ANTSIRABE EN 2016',
                            ],
                            [
                                'first_name' => 'MATADAPA',
                                'last_name' => 'Soamiarina Manoëla',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ABANDON DU TRAITEMENT ANTITUBERCULEUX AU CHRR DE VAKINANKARATRA EN MARS 2017',
                            ],
                            [
                                'first_name' => 'ANDOMANIAINA',
                                'last_name' => 'Fanevanirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRISE EN CHARGE INFIRMIER DES PATIENTS COMATEUX AU CHRR EN 2016',
                            ],
                            [
                                'first_name' => 'FANIRIARIVOLA',
                                'last_name' => 'Anastance',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ETUDE SUR LES MEFAITS DU TABAC CHEZ LES ETUDIANTS DU LYCEE AMBOHIBARY EN 2017',
                            ],
                            [
                                'first_name' => 'HARISOA',
                                'last_name' => 'Annitha',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EVALUATION DES RISQUES INFECTIEUX LIES AU SONDAGE VESICALE AU CHRR ANTSIRABE EN 2017',
                            ],
                            [
                                'first_name' => 'MANAMBINA',
                                'last_name' => 'Delaia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONNAISSANCE DES MERES EN MATIERE DE VACINNATION AU CSB 2 D\'AMPITATAFIKA EN 2017',
                            ],
                            [
                                'first_name' => 'RASOAZANANIRINA',
                                'last_name' => 'Anisha',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EFFET STATURO-PONDERAL DE LA MALNUTRITION EN PEDIATRIE AU CENTRE HOSPITALIER UNIVERSITAIRE FIANARANTSOA EN 2017',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAFELY',
                                'last_name' => 'Edouard',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'VOIE VEINEUSE PERIPHERIQUE AU SERVICE DES URGENCES DU CENTRE HOSPITALIER DE REFERENCE REGIONAL ANTSIRABE EN 2016',
                            ],
                            [
                                'first_name' => 'RAZAFIMAHAFALY',
                                'last_name' => 'Fabien Styve',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ASPECT EPIDEMIO-CLINIQUE DE LA FIEVRE CHEZ L\'ENFANT EN SERVICE PEDIATRIE VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RASOARIVOLA',
                                'last_name' => 'Pascaline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONTRACEPTION ET FEMMES CHRETIENNES DANS LA VILLE D\'IMERINTSIATOSIKA EN 2017',
                            ],
                            [
                                'first_name' => 'RABENARIZAKA',
                                'last_name' => 'Fidenis Zané Georges',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CAUSES ET FACTEURS DES RISQUES DES INFECTIONS NOSOCOMIALES AU CHRR VAKINANKARATRA EN 2017',
                            ],
                            [
                                'first_name' => 'RANDRIANAMBININA',
                                'last_name' => 'Tianjara',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'REALATION SOIGNANT-SOIGNE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL AMORON\'I MANIA EN 2017',
                            ],
                            [
                                'first_name' => 'RAKOTORAHALAHY',
                                'last_name' => 'Tojosoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'QUALITE DE SOINS AU SERVICES DES URGENCES A L\'HOPITAL UNIVERSITAIRE JOSEPH RASETA DE BEFELATANANA EN 2017',
                            ],
                            [
                                'first_name' => 'TAHIRISON',
                                'last_name' => 'José Cechelle',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRESERVATION DE L\'INTIMITE DU PATIENT PENDANT LE SOIN AU CHRR ANTSIRABE EN 2017',
                            ],
                            [
                                'first_name' => 'MANOHISOA',
                                'last_name' => 'Lala Nirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTREURS DE TROUBLE D\'ADAPTATION AU CHANGEMENT DE MILIEU DES ETUDIANTS A L\'UNIVERISITE ADVENTISTE ZURCHER EN 2017',
                            ],
                            [
                                'first_name' => 'RAMAHO',
                                'last_name' => 'Harilalalao Fanomezantsoa Antoine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'GROSSESSE RAPPROCHEE D\'ANDRANOMAFANA BETAFO EN MARS 2017',
                            ],
                            [
                                'first_name' => 'NOMENTSOA TOLOJANAHARY',
                                'last_name' => 'Kantonirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS L\'ESCARRE A L\'HJRB EN 2016',
                            ],
                            [
                                'first_name' => 'RAZANATSIMBA',
                                'last_name' => 'Nomena Sarobidy Angela',
                                'parcours' => 'MAÏEUTIQUE',
                                'memory_title' => 'RISQUE ET BIENFAITS DU RAPPORT SEXUEL AU COURS DE LA GROSSESSE AU CSB II ANOSIZATO',
                            ],

                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2016,
                'name' => 'GOLD',
                'stand_for' => 'Grant Overcoming Life Destiny',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [
                              [
                                'first_name' => 'RABESANDRATANA',
                                'last_name' => 'Laza Nomentsoa',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION D\'UN LOGICIEL DE CHIMIE "MOLECULE "',
                            ],
                            [
                                'first_name' => 'ANDRIANIRINA',
                                'last_name' => 'Dina Lalaina',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION D\'UNE APPLICATION WINDOWS "JEU DE FARITANY"',
                            ],
                            [
                                'first_name' => 'RASOANAIVO',
                                'last_name' => 'Hanitrinirina Michel',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION DU JEU SOCIETE "POLICE & VOLEUR"',
                            ],
                            [
                                'first_name' => 'RAOBELINA',
                                'last_name' => 'Fanilo Endriky Ny Nosy',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION D\'UN JEU "FANORONA"',
                            ],
                            [
                                'first_name' => 'TAMINGA',
                                'last_name' => 'Jemiva Escard',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'DEVELOPPEMENT ET CONCEPTION DE LA GESTION DE STOCK ET VENTE',
                            ],
                            [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Herifaniry Moise',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'SYSTEME DE SURVEILLANCE "SPYKIDS"',
                            ],
                            [
                                'first_name' => 'LALA',
                                'last_name' => 'Julien',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DEVELOPPEMENT D\'UNE APPLICATION DE GESTION DE STOCKS INVENTAIRE DES STOCKS',
                            ],
                            [
                                'first_name' => 'RAJAONARISON',
                                'last_name' => 'Fanja Andritiana',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION DE DEVELOPPEMENT DE GESTION DE PHARMACIE VENTE ET STOCK',
                            ],


                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [
                            [
                                'first_name' => 'RAKOTOASIVELO',
                                'last_name' => 'Feno Herinjaka',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA MARQUE DE LA BETE',
                            ],
                            [
                                'first_name' => 'RAJERISOA',
                                'last_name' => 'Houssen Monodio',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'ERADICATION DEFINITIVE DU PECHE',
                            ],
                            [
                                'first_name' => 'JAOTOMBO',
                                'last_name' => 'Antoine',
                                'parcours' => 'Theologie',
                                'memory_title' => 'COMMENT EVANGELISER LA TRIBU DES SAKALAVA DANS LA REGION MELAKY ET BOENY ?',
                            ],
                            [
                                'first_name' => 'RAKOTOARISOA',
                                'last_name' => 'Tahina Hosea',
                                'parcours' => 'Theologie',
                                'memory_title' => 'HOW GOD REVEALS HIMSELF',
                            ],
                            [
                                'first_name' => 'RANDRIATSITOHERIANA',
                                'last_name' => 'Honoré',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'IMAGE DE DIEU DANS L\'HOMME',
                            ],
                            [
                                'first_name' => 'MARIO',
                                'last_name' => '',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LES DIFFERENTES INTERPRETATIONS DE LA CREATION',
                            ],
                            [
                                'first_name' => 'HARIDJAORIZY',
                                'last_name' => 'Fleurot Rakotomarolahy',
                                'parcours' => 'Theologie',
                                'memory_title' => 'THE SACRIFICE IN THE BIBLE',
                            ],
                            [
                                'first_name' => 'BAYANTE',
                                'last_name' => 'Christian',
                                'parcours' => 'Theologie',
                                'memory_title' => 'HOW TO KEEP THE SABBATH HOLY ?',
                            ],
                            [
                                'first_name' => 'RAZAFIARISON',
                                'last_name' => 'Hasina Lalaina',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE MINISTERE PASTORAL : UN REFLET DU LEADERSHIP DE JESUS',
                            ],
                            [
                                'first_name' => 'ANDRIANIAINA',
                                'last_name' => 'Tafitasoa Jean Robel',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA DELINQUANCE DES ENFANTS PASTORALE ET LA RESPONSABILITE DE PASTEUR EN TANT QUE PERE',
                            ],
                            [
                                'first_name' => 'RASOANANDRIANINA',
                                'last_name' => 'Mirado Elie',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE SYSTEME D\'EVANGELISATION DANS LES LYCEES ADVENTISTES DE MADAGASCAR',
                            ],
                            [
                                'first_name' => 'HERY MAHENINA',
                                'last_name' => 'Ezekiela Ralson',
                                'parcours' => 'Theologie',
                                'memory_title' => 'EVANGELISATION AUPRES DE L\'EGLISE APOKALYPSY',
                            ],
                            [
                                'first_name' => 'RAZAF-MAHAROLAHY',
                                'last_name' => 'Prisque Haingo',
                                'parcours' => 'Theologie',
                                'memory_title' => 'CHRISTIAN SPIRITUAL DISCIPLINE FOR MADAGASCAR',
                            ],
                            [
                                'first_name' => 'ROSA ALL',
                                'last_name' => 'Aimé',
                                'parcours' => 'Theologie',
                                'memory_title' => 'ABRAHAM\'S FAITH',
                            ],
                            [
                                'first_name' => 'RANDRIAMBOAVONJY',
                                'last_name' => 'Thierry Frédéric',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA JUSTIFICATION PAR LA FOI',
                            ],
                            [
                                'first_name' => 'ANDRIANANTENAINA',
                                'last_name' => 'Randrianarivelo',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE SCEAU DE DIEU',
                            ],
                            [
                                'first_name' => 'ANDRIANTSOAMORASATA',
                                'last_name' => 'Jean Nicolas',
                                'parcours' => 'Theologie',
                                'memory_title' => '"FATI-DRA" DANS LE SANCTUAIRE',
                            ],
                            [
                                'first_name' => 'ANDRIAMBAHINY',
                                'last_name' => 'Herison Jimmy',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'OEUVRE DE JESUS SUR LA CROIX POUR L\'HUMANITE',
                            ],
                            [
                                'first_name' => 'RAZAKARIASY',
                                'last_name' => 'Sambatra Solonirina',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA MISSION CHRETIENNE PAR RAPPORT AUX ACTES 26:16-18',
                            ],
                            [
                                'first_name' => 'RABEVOHITRA',
                                'last_name' => 'Roland De Paul',
                                'parcours' => 'Theologie',
                                'memory_title' => 'COMMENT EVANGELISER LA TRIBU BARA D\'AMBOHIMANAMBOLA',
                            ],
                            [
                                'first_name' => 'ANDRIANAINA HARIMALALA',
                                'last_name' => 'Jean Ludi',
                                'parcours' => 'Theologie',
                                'memory_title' => 'FAIRE DES DISCIPLES : CROISSANCE SPIRITUELLE ET RETENTION DES MEMBRES',
                            ],
                            [
                                'first_name' => 'MAHAFENO RAZAFIDINO',
                                'last_name' => 'Jean Clarien',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA MUSIQUE TRADITIONNELLE DE MADAGASCAR : LE SALEGY',
                            ],
                            [
                                'first_name' => 'LOVASOA BERLIER',
                                'last_name' => 'Prince',
                                'parcours' => 'Theologie',
                                'memory_title' => 'EVANGELISM BASED ON THE BOOK OF JOHN : INCARNATIONAL MINISTRY',
                            ],
                            [
                                'first_name' => 'RANDRIASOLOFOSOA',
                                'last_name' => 'Joseph Victor',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE PORT DE VOILE DANS L\'EGLISE 1 CORINTHIENS 11:2 A 16',
                            ],
                            [
                                'first_name' => 'FENITRA',
                                'last_name' => 'Andrianirina',
                                'parcours' => 'Theologie',
                                'memory_title' => 'QUELQUE TYPOLOGIE DANS LE LIVRE DE L\'EXODE',
                            ],
                            [
                                'first_name' => 'RAKOTONOELINA',
                                'last_name' => 'Tsiry',
                                'parcours' => 'Theologie',
                                'memory_title' => 'JUGEMENT DE DIEU',
                            ],


                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'RALAZAMANANTSOA',
                                'last_name' => 'Hariniony Natacha',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'ACCEPTATION DES CONTRACEPTIONS INJECTABLES DANS LE CSB2 ANTSOANTANY EN 2013',
                            ],
                            [
                                'first_name' => 'MANITRA NIAVO',
                                'last_name' => 'Sabrina Kathoune Mahmad',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LA SURVEILLANCE DE LA GROSSESSE PRECOCE : CAS DU CSB II D ANTSOANTANY EN 2013 A 2014',
                            ],
                            [
                                'first_name' => 'HARIJAONA',
                                'last_name' => 'Olitiana Narindra Irma',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LA PLACE DES HOMMES DEVANT LA PLANIFICATION FAMILIALE DANS LA VILLE D ANTANANARIVO EN 2013',
                            ],
                            [
                                'first_name' => 'RAZAFINDRAVELO',
                                'last_name' => 'Josianne',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'FACTEURS FAVORISANTS DES DECES MATERNELS A LA MATERNITE DU CHRRA DE VAKINANKARATRA PENDANT L ANNEE 2012-2013',
                            ],
                            [
                                'first_name' => 'DINANOMENJANAHARY',
                                'last_name' => 'Fanomezantsoa Evaniaina',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'L HEMORRAGIE DU PREMIER TRIMESTRE DE LA GROSSESSE EN SERVICE MATERNITE ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'MIRAISOA',
                                'last_name' => 'Jualine',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'GESTITE APRES 35 ANS AU CSBII ANTANIMANDRY EN 2016',
                            ],
                             [
                                'first_name' => 'RAVAOHARIMBOLA',
                                'last_name' => 'Harsulus Jeminah Olesya',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'PLACE DE LA CONSULTATION PRE NATALE AU CENTRE DE SANTE DE BASE NIVEAU II ANSTOATANY EN MARS 2016',
                            ],
                            [
                                'first_name' => 'RASOAMANAMPRY',
                                'last_name' => 'Marie Julie',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'PRISE EN CHARGE DE L ECLAMPSIE VUE AU CHRR D ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'FARATINA',
                                'last_name' => 'Fanomezantsoa',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LA GROSSESSE PRECOCE A AMBATOFINANDRAHANA EN 2015',
                            ],
                            [
                                'first_name' => 'RAHAINGOZANDRISOA',
                                'last_name' => 'Maryse Sylvie',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'FACTEURS DE MOTIVATION DES FEMMES A ACCOUCHER AU CSB II MANANDONA EN 2015',
                            ],
                             [
                                'first_name' => 'RANAIVO',
                                'last_name' => 'Bodovololona Elisa',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'ETUDE EPIDEMIO-CLINIQUE DE LA MALNUTRITION AIGUE AU SERVICE DE PEDIATRIE VAKINANKARATRA EN 2015',
                            ],
                            [
                                'first_name' => 'VONIMANITRA',
                                'last_name' => 'Mamielisoa Philie Natholie',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'CONNAISSANCE DES ADOLESCENTES SUR L AVORTEMENT PROVOQUE AU LYCEE AMBATOFINANDRAHANA EN 2016',
                            ],
                            [
                                'first_name' => 'RAHERILALAO',
                                'last_name' => 'Olivia Mitantsoa',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LES FACTEURS LIMITANT DE L ALLAITEMENT MATERNEL EXCLUSIF DANS ME CSBII D ANSTOANTANY EN 2016',
                            ],
                             [
                                'first_name' => 'RASOAMAMPIONONA',
                                'last_name' => 'Beatrice',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'DYSMENORHEE DES JEUNES FILLES DANS LE DEPARTEMENT NURSING DE L UNIVERSITE ADVENTISTE ZURCHER EN 2016',
                            ],
                            [
                                'first_name' => 'RAMANANDRAISOA',
                                'last_name' => 'Nanno Fajulah',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'DECHIRURE PERINEALE AU CENTRE HOSPITALIER DE REFERENCE DE DITRICT II D AMBATOFINANDRAHANA EN 2016',
                            ],
                            [
                                'first_name' => 'RAHANTARISOA',
                                'last_name' => 'Josia Honobelle',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'ABANDON DU CONTRACEPTIF INJECTABLE AU CENTRE DE SANTE DE BASE D ANTSOANTANY EN 2015',
                            ],
                             [
                                'first_name' => 'ZANAMARO',
                                'last_name' => 'Fanomezantsoa',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'HYGIENNE CORPORELLE ET VESTIMENTAIRE DES FEMMES ENCEINTES AU CENTRE DE SANTE DE BASE ANTSOANTANY EN 2015',
                            ],
                             [
                                'first_name' => 'ROSE NOMENJANAHARY',
                                'last_name' => 'Mauricia',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'AVORTEMENT SPONTANE DE LA FEMME AU SERVICE MATERNITE DE CHD BETAFO EN 2014-2015',
                            ],
                            [
                                'first_name' => 'ANJARAHARINJO',
                                'last_name' => 'Tongasoa Najoro',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'SUPPEMENTATION EN FER ACIDE FOLIQUE CHEZ LES FEMMES ENCEINTES AU CSBII ARIVONIMAMO EN 2015',
                            ],
                            [
                                'first_name' => 'IOLA',
                                'last_name' => 'Smine',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'DEPISTAGE DU CANCER DU COL DE L UTERSUS DES FEMMES AU FOKONTANY DE TOMBOARIVO ANTSIRABE I EN 2015',
                            ],
                            [
                                'first_name' => 'ANDRIAMASIARIVONY',
                                'last_name' => 'Manantsalama Aina Rivosoa',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LES FACTEURS DETERMINANTS DE LA MORTALITE NEONATALE AU SERVICE DE NEONATALOGIE ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'RASODINIRINA',
                                'last_name' => 'Nantenaina Sarobidy',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'QUALITE DE L ACCUEIL A LA MATERNITE DU CHU FIANARANTSOA EN 2016',
                            ],
                            [
                                'first_name' => 'RALALAHARISOA',
                                'last_name' => 'Véronique',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'CRITERES DES DIAGNOSTICS DE SALPINGITE DANS LA CHRR DU VAKINANKARATRA EN 2015',
                            ],
                             [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Martinà',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'LES FACTEURS DETERMINANT LES CIRCULAIRES DU CORDON AU CSB II ANDRANOMANELATRA EN 2014-2015',
                            ],
                            [
                                'first_name' => 'RASOANIFANIRY',
                                'last_name' => 'Sitrakiniaina Nathalie',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'FACTEURS DETERMINANTS DE LA PREMATURITE AU SERVICE DE NEONATOLOGIE DU CHRR VAKINANKARATRA EN 2',
                            ],
                            [
                                'first_name' => 'RIVONJARATIANA',
                                'last_name' => 'NANTENAINA',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'PRESENTATIONS DU SIEGE AU CSB II ANDRANOMANELATRA EN 2013-2014',
                            ],
                             [
                                'first_name' => 'SOAVINIAINA',
                                'last_name' => 'Sylvana',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'ACCOUCHEMENT A DOMICILE AU FOKONTANY DE TSARAMODY VINANINONY EN 2015',
                            ],
                             [
                                'first_name' => 'IARIMALALA',
                                'last_name' => 'Eléonore Célestine',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'AVORTEMENT INCOMPLET ET ASPIRATION MANUELLE INTRA-UTERINE AU CHRR D ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'TAFITASOANIRINA',
                                'last_name' => 'Jeannette',
                                'parcours' => 'Sage Femme',
                                'memory_title' => 'REFLEXION SUR LE MOTIF D\'ADHESION A LA METHODE CONTRACEPTIVE CHEZ LES FEMMES DE BELAZAO EN 2015',
                            ],
                             [
                                'first_name' => 'RAMIANDRISOA',
                                'last_name' => 'Lalaina Fanomezamboninahitra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SATISFACTION DES SOIGNANTS AU CENTRE HOSPITALIER DE REFERENCE REGIONAL AMORON\'I MANIA EN 2015',
                            ],
                            [
                                'first_name' => 'VOLOLONIAINA',
                                'last_name' => 'Joeline Lanto Herilala Zo Nehemia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ASPECT EPIDEMIO-CLINIQUE DU PALUDISME GRAVE AU SERVICE DE PEDIATRE DE VAKINANKARATRA EN 2014',
                            ],
                            [
                                'first_name' => 'ANDRIAMAHAZOSOA',
                                'last_name' => 'Marie Théodorette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RELATION SOIGNANT-SOIGNE AU SERVICE DE MEDECINE AU CHRR ANTSIRABE',
                            ],
                            [
                                'first_name' => 'NARINDRANJANAHARY',
                                'last_name' => 'Yolende',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TRAUMATISME CRANIEN AU CENTRE HOSPITALIER DE REFERENCE REGIONALE D\'ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'ANDRINIAINA',
                                'last_name' => 'Velson Sabine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRESTATION INFIRMIERE: LA REACTION DES MALADES AU SERVICE MEDECNE DU CHRR VAKINAKARATRA EN 2016',
                            ],
                            [
                                'first_name' => 'ZARASOA',
                                'last_name' => 'Nini Armonde',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INFECTION SEXUELLEMENT TRANSMISSIBLES CHEZ L\'ADOLESCENT DANS LE CHD 2 ANDAPA EN 2015',
                            ],
                            [
                                'first_name' => 'JAOFERA',
                                'last_name' => 'Ando Nantenaina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREMIER LEVER TARDIF DES POST-OPERES AU CENTRE HOSPITALIER DE REFERENCE REGIONALE D\'AMBOSITRA EN MARS 2016',
                            ],
                            [
                                'first_name' => 'RANAIVO',
                                'last_name' => 'Zafiarivelo Sandra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HYGIENE CORPORELLE DES MALADES HOSPITALISEES AU CENTRE HOSPITALIER DE REFERENCE REGIONALE AMBOSITRA EN 2016',
                            ],
                            [
                                'first_name' => 'RAVAKINIAINA',
                                'last_name' => 'Kezia Mampionona',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'Infection respiratoire aigüe chez l\'enfant moins de 5 ans à Antsoantany en 2016',
                            ],

                            [
                                'first_name' => 'RANDRIANALISON',
                                'last_name' => 'Fenosoa Aksa Mally',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCIDENT DE TRAVAIL DES TRAVAILLEURS EN ATELIER DE BOIS A ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'RAKOTOSON',
                                'last_name' => 'Fanilo Malala Ando Fitiavana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TABAGISME CHEZ LES JEUNES DE 15 A 20 ANS EN CLASSE DE PREMIERE A AMBOHIMAMORY EN 2016',
                            ],
                            [
                                'first_name' => 'TOJOSOA',
                                'last_name' => 'Jedidia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MALADIE GRIPPALE AU CAMPUS DE L\'UNIVERSITE ADVENTISTE ZURCHER EN 2015-2016',
                            ],
                            [
                                'first_name' => 'CLAVER',
                                'last_name' => 'Stéphanie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREVENTION DES COMPLICATIONS POST-OPERATOIRES CHEZ LES PORTEURS DE PROTHESE TOTALE DE LA HANCHE A EPICURA EN 2013',
                            ],
                            [
                                'first_name' => 'RANDRIANASOLO',
                                'last_name' => 'Armand',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DIARRHEE CHEZ LES ENFANTS DE 6 MOIS A 5 ANS AU CSB 2 MANDROSOHASINA EN 2015',
                            ],
                            [
                                'first_name' => 'RAVELOMANITRINIAVO VOLOLONIRINA',
                                'last_name' => 'Tatamo',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HYGIENNE BUCCO-DENTAIRE DES ENFANTS SCOLARISES A L\'ECOLE PRIMAIRE PUBLIQUE D\'ANTSAPANIMAHAZO EN 2016',
                            ],
                            [
                                'first_name' => 'FANANTENANASOA',
                                'last_name' => 'Mendrika Johanà',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES FACTEURS DETERMINANTS DU DIABETE DANS LE SERVICE D\'ENDOCRINOLOGIE A L\'HOPITAL UNIVERSITAIRE DE BEFELATANANA EN 2015',
                            ],
                            [
                                'first_name' => 'RANDRIAMANANTENA',
                                'last_name' => 'Lanja Tokinomenjanahary',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RISQUES D\'ACCIDENT D\'EXPOSITION AU SANG CHEZ LES ETUDIANTS NURSING DE L\'UNVERSITE ADVENTISTE ZURCHER EN 2015',
                            ],
                            [
                                'first_name' => 'HERILANTO',
                                'last_name' => 'Ange Vanessa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PERSONNE VIVANT AVEC LE VIH/SIDA A L\'HUJRB EN 2015',
                            ],
                            [
                                'first_name' => 'ZARASOA',
                                'last_name' => 'Françoise',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DROITS DES PATIENTS ET PRESTATION INFIRMIERE AU CENTRE HOSPITALIER REGIONAL DE VAKINANKARATRA EN 2016',
                            ],
                            [
                                'first_name' => 'RABEMANANJARA',
                                'last_name' => 'Fanahy Henri',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INTOXICATION MEDICAMENTEUSE VOLONTAIRE AU SERVICE D\'URGENCE DU CHRR VAKINANKARATRA EN 2015',
                            ],
                            [
                                'first_name' => 'RABEMAHAZAKA',
                                'last_name' => 'Jeannot',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'MISE EN CONDITION PRE-HOSPITALIERE DES MALADES ADMIS A L\'URGENCE DU CHRR VAKINANKARATRA EN 2016',
                            ],
                            [
                                'first_name' => 'RANDRIANAHENDRY',
                                'last_name' => 'Todiravo Romuald',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ASPECT EPIDEMIO-CLINIQUE DE LA DESHYDRATATION AIGUE AU SERVICE DE PEDIATRIQUE DE VAKINANKARATRA EN 2015',
                            ],
                            [
                                'first_name' => 'SOLOFO',
                                'last_name' => 'Arisoa José',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DIAGNOSTIC PRECOCE ET ROLE INFIRMIERS DEVANT L\'ACCIDENT VASCULAIRE CEREBRALE, AU CHRR ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'RAKOTOARIJAONA',
                                'last_name' => 'Soa Elimanitra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TOXI-INFECTION ALIMENTAIRE COLLECTIVE AU SERVICE DES URGENCES DU CENTRE HOSPITALIER DU REFERENCE REGIONAL DU VAKINANKARATRA EN 2015',
                            ],
                            [
                                'first_name' => 'RAHARINIRINA',
                                'last_name' => 'Hery Mamitiana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'AUGMENTATION DE TAUX DES BILHARZIOSES CHEZ LES PATIENTS HOSPITALISES AUX CHRR D\'AMBOSITRA EN 2014',
                            ],
                            [
                                'first_name' => 'RASOLONJATOVO',
                                'last_name' => 'Luca',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ROLE INFIRMIER AVANT, PENDANT, APRES L\'INTUBATION TRACHEALE EN SERVICE REANIMATION AU CHRR ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'RASAMIVELO',
                                'last_name' => 'Ferdinaud Nylsen',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS L\'HEMORRAGIE DIGESTIVE A CHUJRA EN 2015',
                            ]


                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2015,
                'name' => 'SHARE',
                'stand_for' => 'Serving Humbly And Reaching Excellence',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [

                              [
                                'first_name' => 'ANDRIANARILIVA',
                                'last_name' => 'Mario Heriniaina',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CHATROOM',
                            ],
                            [
                                'first_name' => 'RAMONTARISON',
                                'last_name' => 'Jonathan',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'GESTION DE VOTE DU COMITE ADMINSTRATIF DE L\'UAZ',
                            ],
                            [
                                'first_name' => 'TRILAVINIRAINY',
                                'last_name' => 'Rabeva Elivah',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'AUZ STUDENT MANAGEMENT',
                            ],
                            [
                                'first_name' => 'RANDRIANARILALA',
                                'last_name' => 'Tojosoa Joël',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'APPLICATION DE GESTION DES ETUDIANTS EN NURSING: NURSING DEPARTEMENT',
                            ],
                            [
                                'first_name' => 'RAMAROKOTO',
                                'last_name' => 'Marina Niaina',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION D\'UN SITE WEB E-COMMERCE',
                            ],
                            [
                                'first_name' => 'BEBO',
                                'last_name' => 'Geraldo Ritchman',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'SYSTEME DE GESTION D\'EMPLOI DU TEMPS',
                            ],
                            [
                                'first_name' => 'TOKINIAINA',
                                'last_name' => 'Tsiorimalala Rivomanana',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'CONCEPTION ET DEVELOPPEMENT D\'UN BUREAU VIRTUAL OFFICE',
                            ],

                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                           [
                                'first_name' => 'ANDRIANASOLO',
                                'last_name' => 'Célia',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'HYGIENE ET MODE DE VIE DES FEMMES ENCEINTES AU CENTRE DE SANTE MANANDONA EN 2014',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAZANANY',
                                'last_name' => 'Faniriarisoa Miharijaona',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'LA PRATIQUE DE L\'EDUCATION SANITAIRE PAR LES PARAMEDICAUX AU CHRR ANTSIRABE',
                            ],
                            [
                                'first_name' => 'RASOARILINA MARIE',
                                'last_name' => 'Violette Nivelice',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS FAVORISANTS LE RETARD DE LA CONSULTATION PRENATALE DANS LE CSB 2 MANANDONA EN 2014',
                            ],
                            [
                                'first_name' => 'RAVOTSAROVANA',
                                'last_name' => 'Lovatina',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'PRISE EN CHARGE DES NOUVEAUX-NÉS PRÉMATURÉS AU CHRR ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'HAJAHERINIAINA',
                                'last_name' => 'Gabriella',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'SURVEILLANCE DU POST-PARTUM AU CENTRE DE SANTE DE BASE MIANDRARIVO EN 2015',
                            ],
                            [
                                'first_name' => 'SOLOFONIAINA',
                                'last_name' => 'Hasin-dRaozy',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'INSUFFISANCE PONDERALE DES ENFANTS DE 0 À 2 ANS DANS LES 3 CSB DU SDSP ANTSIRABE 1 EN 2014',
                            ],
                            [
                                'first_name' => 'LANTONIANA',
                                'last_name' => 'Viviane',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'PLACE DES HOMMES DEVANT LA PLANNIFICATION FAMILIALE AU CSB 2 DE MANANDONA EN 2014',
                            ],
                            [
                                'first_name' => 'RAZAFIMALALA',
                                'last_name' => 'Fanomezantsoa',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS DETERMINANTS DE LA GROSSESSE PRECOCE A ANDRANOMANELATRA EN 2014',
                            ],
                            [
                                'first_name' => 'RAHELIJAONA',
                                'last_name' => 'Hanitroliva',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'ACCOUCHEMENT PREMATURE AU SERVICE DE LA MATERNITE DU CHRR D\'ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'HAINGOARISOA VOAHANGINIRINA',
                                'last_name' => 'Nadia Nicole',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'LES FEMMES SANS COUVERTURE CONTRACEPTIVE DANS LE FOKONTANY D\'IVANJA EN 2014',
                            ],

                            [
                                'first_name' => 'RANDRIANOELINA',
                                'last_name' => 'Ny Avoko Andosoa',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'CONTRACEPTIF INJECTABLE AU CENTRE DE SANTE DE BASE NIVEAU I AMPARIBOHITRA ANNEE 2013',
                            ],
                            [
                                'first_name' => 'RAKOTONIRINA',
                                'last_name' => 'Solo Narindra',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS D HYPERTNESION ARTERIELLE PENDANT LA GROSSESSE AU CENTRE HOSPITALIER ANTSIRABE EN 2012 AU 2014',
                            ],
                            [
                                'first_name' => 'RABETSARA',
                                'last_name' => 'Vatosoa Hortense',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'ACCOUCHEMENT NON ASSISTE A IHARANA SAHAMADIO FISAKANA EN 2013',
                            ],
                            [
                                'first_name' => 'RASOANANDRIANINA',
                                'last_name' => 'Mino Famonjena',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'INFECTION NEONATALE PRECOCE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE DE VAKINANKARATRA EN 2014',
                            ],
                            [
                                'first_name' => 'RAMIANDRASOA',
                                'last_name' => 'Raymonde',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'RISQUE INFECTUEUX AU SERVICE DE NEONATALOGIE DU CENTRE HOSPITALIER DE REFERENCE REGIONALE ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'ANDRIANAINA HARIMALALA',
                                'last_name' => 'Léa Prisca',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'PLACENTA PRAEVIA AU CENTRE HOSPITALIER UNIVERSIAIRE DE FIANARANTSOA EN 2013-2014',
                            ],
                            [
                                'first_name' => 'RAVAONIRINA',
                                'last_name' => 'Malala Hanitra',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS DES RISQUES D ECLAMPSIE DANS LE SERVICE MATERNITE DU CENTRE HOSPITALIER DE REFERENCE REGIONAL ANTSIRABE DU 2012-2014',
                            ],
                            [
                                'first_name' => 'HASINARIMANANA',
                                'last_name' => 'Tafitasoa Oliva',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'TAUX DE  COUVERTURE EN QUATRIELE CONSULTATION PRENATALE AU DISTRICT D ANTSIRABE I',
                            ],
                            [
                                'first_name' => 'VATSY',
                                'last_name' => 'Anjaratiana Valisoa',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'ABANDON DE LA CONTRACEPTIVE ORALE AU CENTRE DE SANTE DE BASE D ARIVONIMAMO EN 2015',
                            ],
                            [
                                'first_name' => 'RASOANANDRASANA',
                                'last_name' => 'Estelle',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'PRATIQUE DE L EPISIOTMIE AU CENTRE HOSPITALIER DE REFERENCE REGIONALE DE VAKINANKARATRA: LIMITE ET PERSPECTIVE EN 2015',
                            ],
                             [
                                'first_name' => 'NAIVOARIVONY',
                                'last_name' => 'Farnirina',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'PREVALENCE DES UTILISATRICES DU CONTRACEPTIVE INJECTABLE AU CENTRE DE SANTE DE BASE D ANDRANOMANELATRA EN 2014',
                            ],
                             [
                                'first_name' => 'RAKOTOMANANA',
                                'last_name' => 'Voniaina Fishya',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'HYPERTENSION ARTERIELLE GRAVIDIQUE AU CENTRE HOSPITALIER DE REFERENCE REFIONALE DU VAKINANKARATRA EN 2014',
                            ],
                             [
                                'first_name' => 'RAMAROARIJAONA',
                                'last_name' => 'Salohy Ny Aina Milka',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'COMA ETHYLIQUE AU SERVICE URGENCE DU CHRR ANTSIRABE L ANNEE 2014',
                            ],
                            [
                                'first_name' => 'MAMIARY',
                                'last_name' => 'Cléante',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'DYSMENORRHEE DES ETUDIANTES TROISIEME ANNEE NURSING A L UNIVERSITE ADVENTISTE ZURCHER EN 2015',
                            ],
                             [
                                'first_name' => 'RAKOTOELSON',
                                'last_name' => 'Andrianantenaina Dinanjarasoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DIARRHÉE CHEZ LES ENFANTS DE 12  À 24 MOIS AU CSB 2 VALABETOKANA EN 2014',
                            ],
                            [
                                'first_name' => 'RAZANADRAKOTO',
                                'last_name' => 'Hary El Asna',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INFIRMIERE DEVANT UNE INTOXICATION DE L\'ORGANOPHOSPHORE AU SERVICE D\'URGENCE CHRR ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RAHARIVOLOLONA',
                                'last_name' => 'Hanitriniaina Violette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INFIRMIER FACE AUX URGENCES A L\'HOPITAL DE REFERENCE DU VAKINAKARATRA EN 2015',
                            ],
                            [
                                'first_name' => 'RANDRIANTSITOHAINA',
                                'last_name' => 'Herve',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATION DE CYSTICERCOSE DANS LE SERVICE DE NEUROLOGIE DE L\'HOPTTAL UNIVERSITAIRE JOSEPH RASETA BEFELATANANA EN 2014',
                            ],
                            [
                                'first_name' => 'RAVAVIKONDRAINETSIHALA',
                                'last_name' => 'Sagette Fimaju 4',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'IMPACT DE LA MORT AUX INFIRMIERS: CAS DU CHRR ANTSIRABE EN 2015',
                            ],
                            [
                                'first_name' => 'RASOLOARISOA',
                                'last_name' => 'Louisette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS ETIOLOGIQUES DE L\'INSUFFISANCE RENALE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL VAKINANKARATRA EN 2013-2014',
                            ],
                            [
                                'first_name' => 'RABEARIVELO',
                                'last_name' => 'Tojo Handisoa S.',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS L\'ASCITE DANS LE CENTRE HOSPITALIER DE REFERENCE REGIONAL AMBOSITRA EN 2014',
                            ],
                            [
                                'first_name' => 'RANDRIATAHINA',
                                'last_name' => 'Maminjatovo Harisoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CELLULITE AU SERVICE D\'URGENCE DU CENTRE HOSPITALER DE REFERENCE REGIONAL DE VAKINAKARATRA EN 2013-2014',
                            ],
                            [
                                'first_name' => 'RAMANANTSOA',
                                'last_name' => 'Nomenjanahary Tahiry Marinah',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EDUCATION THERAPEUTIQUE DE L\'ASTHME AIGUE GRAVE AU CHRR ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RASOLO',
                                'last_name' => 'Devine Zela',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'BRULURE AU SERVICE D\'URGENCE DU CENTRE HOSPITALIER DE VAKINANKARATRA EN 2013-2014',
                            ],
                            [
                                'first_name' => 'ANDRIANARIVELO',
                                'last_name' => 'Yvette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TENTATIVE DE SUICIDE AUX URGENCES DU CENTRE HOSPITALIER DE REFERENCE REGIONALE DU VAKINANKARATRA EN 2014',
                            ],
                            [
                                'first_name' => 'HARINANTENAINA',
                                'last_name' => 'Vololomihanta',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'OBÉSITÉ DE L\'ÂGÉE DE 20 ANS ET PLUS CHEZ LES VENDEURS(EUSES) DU MARCHÉ D\'ASABOTSY EN 2015',
                            ],
                            [
                                'first_name' => 'RAZANAMANDROSO',
                                'last_name' => 'Bakolinirina Herisoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'OTITE CHEZ L\'ENFANT DE 12-36 MOIS A VOHIJANAHARY EN 2015',
                            ],
                            [
                                'first_name' => 'RAMAMINJANAHARY',
                                'last_name' => 'Tambinomena Hantaharimina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'QUALITÉ DE L\'ACCUEIL ET DES SOINS DU CENTRE HOSPITALIER DE RÉFÉRENCE RÉGIONAL MIARINARIVO EN 2014',
                            ],
                            [
                                'first_name' => 'FELANAMBINITSOA',
                                'last_name' => 'Falinaniaina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'AUTOMÉDICATION DES USAGERS DANS LE FOKONTANY TSARAFIRAISANA EN FÉVRIER-MARS 2015',
                            ],
                            [
                                'first_name' => 'RAVOMANANTSOA',
                                'last_name' => 'Jobin Laurent',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRISE EN CHARGE DE L\'HEMORRAGIE DIGESTIVE HAUTE EN SERVICE D\'URGENCE AU CHRR ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RABEFIAVY',
                                'last_name' => 'Noelisoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA CARIE DENTAIRE CHEZ LES ÉLÈVES AU LYCÉS PRIVÉ ADVENTISTE JULIEN RAMAMONJISOA EN 2015',
                            ],
                            [
                                'first_name' => 'NARIENNE',
                                'last_name' => 'Aidie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATION DE LA TUBERCULOSE PULMONAIRE DANS LE SERVICE DES MALADIES RESPIRATOIRE D\'ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RASOARILALA',
                                'last_name' => 'Marie Adeline',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS DE L\'ACCIDENT VASCULAIRE CEREBRALE AU CENTRE HOSPITALIER D\'ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RASOLONIRINA MAZAVA BERTHINE',
                                'last_name' => 'Olga',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PALUDISME GRAVE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DU SERVICE MEDECINE DE MAEVATANANA EN 2014',
                            ],
                            [
                                'first_name' => 'RAMAHATRATRA',
                                'last_name' => 'Armand',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INFECTION SEXUELLEMENT TRANSMISSIBLE CHEZ LES JEUNES À BEFANDRIANA-NORD EN 2014',
                            ],
                            [
                                'first_name' => 'RANJAKA',
                                'last_name' => '',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FAIBLE TAUX DE COUVERTURE VACCINAL EN BGG DANS LA COMMUNE D\'ANTSOANTANY EN 2014',
                            ],
                            [
                                'first_name' => 'RAKOTOARIMANANA',
                                'last_name' => 'Santatranirina Herifidy Aseth',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRÉVENTION DES INFECTIONS NÉONATALES AU CENTRE HOSPITALIER DE RÉFEÉRENCE RÉGIONAL ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'ANDRIANTSOATOVONIAINA',
                                'last_name' => 'Rodin',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATIONS RESPIRATOIRES POST OPERATOIRES AU CENTRE HOSPITALIER DE REFERENCE REGIONAL D\'AMBOSITRA EN 2014',
                            ],
                            [
                                'first_name' => 'ANDRINIRINA',
                                'last_name' => 'Fitia Setra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LE RAPPORT SEXUEL PRECOCE CHEZ LES LYCEENS CLASSE DE PREMIERE EN 2014-2015',
                            ],
                            [
                                'first_name' => 'RAMANANDRAIBE',
                                'last_name' => 'Tojonirina Harilala',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCIDENTS ET INCIDENTS POST OPERATOIRES AU CENTRE HOPITALIER DE REFERENCE D\'AMBOSITRA EN 2014',
                            ],
                            [
                                'first_name' => 'RAZAFINDRALISON',
                                'last_name' => 'Hélène',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS DE LA GASTROENTERITE AIGUE SERVICE PEDIATRE DU CHRR ANTSIRABE ',
                            ],
                            [
                                'first_name' => 'RAFALIJAO',
                                'last_name' => 'Dedoile',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CRISE CONVULSIVE APYRETIQUE RECIDIVANTE AU SERVICE PEDIATRIE DU CENTRE HOSPITALIER DE REFERENCE REGIONAL ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'MALALANIRINA',
                                'last_name' => 'Daniella',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMMUNICATION SOIGNANT-SOIGNÉ EN PÉDIATRIE AU CENTRE HOSPITALIER UNIVERSITAIRE DE FIANARANTSOA EN 2014',
                            ],
                            [
                                'first_name' => 'RAHARIMIADANA',
                                'last_name' => 'Nomenjanahary Herilalaina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TOXI-INFECTION ALIMENTAIRE AU SERVICE DES URGENCES DU CENTRE HOSPITALIER D\'ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RANDRIAMBELOLAZA',
                                'last_name' => 'Tsimatahotra',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INTUBATION TRACHEALE AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DE VAKINANKARATRA EN 2014',
                            ],
                            [
                                'first_name' => 'MIARINTSOA',
                                'last_name' => 'Andriantoky',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DESHYDRATATION AIGUE AU SERVICE REDIATRIE DU CENTRE HOSPITALIER DE REFERENCE REGIONAL D\'ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RAHARIVELOSOA',
                                'last_name' => 'Tsaroaniaina Rinah',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ACCIDENT DE CIRCULATION A L\'URGENCE DE L\'HOPITAL DE REFERENCE DE VAKINANKARATRA EN 2014 ',
                            ],
                            [
                                'first_name' => 'HASINIAINA',
                                'last_name' => 'Fanilo Arisoa Larissa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'BILHARZIOSE AU FOKONTANY D\'AMPANIVANA EN 2015: FACTEURS FAVORISANT',
                            ],
                            [
                                'first_name' => 'SAHOLIMALALA',
                                'last_name' => 'Haingotiana Julie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'BRONCHIOLITE AIGUË DU NOURISSON 0 - 24 MOIS AU SERVICE PÉDIATRIE AMBOHIMIANDRA LE PREMIER TRIMESTRE 2015',
                            ],
                            [
                                'first_name' => 'RAHERIMALALA',
                                'last_name' => 'Joelinirina Fanomezantsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ARTHROSE ET THERMALISME AU CENTRE NATIONAL DE CRENOTHERAPIE ET DE THERMOCLIMATISME EN 2014',
                            ],
                            [
                                'first_name' => 'RAKOTOJAONA',
                                'last_name' => 'Jean Eddy',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HÉMORRAGIE DIGESTIVE HAUTE OBSERVÉE AU CENTRE HOSPITALIER DE DISTRICT D\'AMBATOLAMPY EN 2014',
                            ],
                            [
                                'first_name' => 'RALEVARISOA',
                                'last_name' => 'Juliana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EDUCATION POUR UN CHARGEMENT DE COMPORTEMENT DES ALCOOLIQUES AU FOKONTANY D\'ANTSAPANIMAHAZO EN 2014',
                            ],
                            [
                                'first_name' => 'RABENJANAHARY',
                                'last_name' => 'Tovoniaina Elie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INFECTION DE L\'HELICOBACTER PYLORI AU CHRR DU VAKINANKARATRA EN 2014',
                            ],
                            [
                                'first_name' => 'RAJAONARIVELO',
                                'last_name' => 'Andriamifidy Misantatra Henintsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'STRESS DES ÉTUDIANTS EN NURSING 3 ÈME ANNÉE EN 2014-2015 À L\'UAZ',
                            ],
                            [
                                'first_name' => 'RAMAHOLIARISOA',
                                'last_name' => 'Norotiana Miriamme',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'AVENIR FLOU DE LA PROFESSION DES INFIRMIERS GRADUES EN 2015 DE L\'UAZ',
                            ],



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2014,
                'name' => 'HOPE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [
                            [
                                'first_name' => 'RANDRIAMIALISOA',
                                'last_name' => 'Aina Tiana',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'STOCK MANAGEMENT OF STORE',
                            ],


                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'ANDRIANANTENAINA',
                                'last_name' => 'Herisoa',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE DIMANCHE ET LE CHRISTIANISME',
                            ],
                            [
                                'first_name' => 'RAKOTOARIMANANA',
                                'last_name' => 'Aina Nirina Fanomezantsoa',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'ASSURANCE DE SALUT EN JESUS CHRIST',
                            ],
                            [
                                'first_name' => 'ANDRIAMANANTENARIMALALA',
                                'last_name' => 'Jean Felix',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA GRANDE CONTROVERSE SUR LE JOUR DE LA MORT DU CHRIST',
                            ],
                            [
                                'first_name' => 'RAHARISON',
                                'last_name' => 'Herinomenjanahary',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA PREDESTINATION, MYTHE OU REALITE',
                            ],
                            [
                                'first_name' => 'TSIAVELA',
                                'last_name' => 'Rolland',
                                'parcours' => 'Theologie',
                                'memory_title' => 'JESUS DANS L\'ISLAM',
                            ],
                            [
                                'first_name' => 'RAJAONARISON',
                                'last_name' => 'Richard',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE JEUNE',
                            ],
                            [
                                'first_name' => 'RAKOTOVAO ANDRIANKOVA',
                                'last_name' => 'Davidson',
                                'parcours' => 'Theologie',
                                'memory_title' => 'PREEXISTANCE DU CHRIST',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAINIBE',
                                'last_name' => 'Hasinjanahary Fandresena Tahirisoa Koloina',
                                'parcours' => 'Theologie',
                                'memory_title' => 'CONSERVER LES NOUVEAUX CONVERTIS : CROISSANCE DES MEMBRES DE L\'EGLISE',
                            ],
                            [
                                'first_name' => 'RAKOTOARISON',
                                'last_name' => 'Nono Liva',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE MYSTERE DE LA PURIFICATION DU SANCTUAIRE',
                            ],
                            [
                                'first_name' => 'FARAMANANA',
                                'last_name' => 'Gatien',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE CHRETIEN ET LA POLITIQUE',
                            ],
                            [
                                'first_name' => 'HAJA ANDRIAMANANKASINA',
                                'last_name' => 'Rija',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA JUSTICE DE DIEU EN JESUS CHRIST',
                            ],
                            [
                                'first_name' => 'ANDRIAMBOLATIANA',
                                'last_name' => 'Fitahiana',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA PROPHETIE DES 70 SEMAINES DANS DANIEL 9',
                            ],
                            [
                                'first_name' => 'RAMANONINTSOA',
                                'last_name' => 'Ravelonanosy Alain',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA PRIERE ADRESSE DIRECTEMENT A JESUS',
                            ],
                            [
                                'first_name' => 'ANDRIANTSOA SOLOFONIRINA',
                                'last_name' => 'John Willy',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LE MIRACLE ET L\'EGLISE D\'AUJOURD\'HUI',
                            ],
                            [
                                'first_name' => 'RAVELOMANANA',
                                'last_name' => 'Hajaniaina Marc',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'EVANGELISATION DANS LA REGION DE VAKINANKARATRA FACE AU RETOURNEMENT DES MORTS',
                            ],
                            [
                                'first_name' => 'DJAOZARA',
                                'last_name' => 'Landry',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA SPIRITUALITE DES MEMBRES DE L\'EGLISE',
                            ],
                            [
                                'first_name' => 'RAJAONARISON',
                                'last_name' => 'Enon',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LA PREPARATION AU MARIAGE EFFICACE',
                            ],
                            [
                                'first_name' => 'BUSVIAH',
                                'last_name' => 'Shri-Krishna',
                                'parcours' => 'Theologie',
                                'memory_title' => 'COMMENT EVANGELISER DANS UN MILIEU ETRANGER AU MESSAGE CELESTE',
                            ],
                            [
                                'first_name' => 'ANOUSHKA',
                                'last_name' => 'Plassan',
                                'parcours' => 'Theologie',
                                'memory_title' => 'EVANGELISATION PERSONNELLE : OUTIL DETERMINANT DANS LE DEFI DE L\'HINDOUISME A MAURICE',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                            [
                                'first_name' => 'RAFANOMEZANTSOANIANA',
                                'last_name' => 'Christine',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'GROSSESSE PRECOCE CHEZ LES ADOLESCENTES DE 11 À 19 ANS AU CSB II MAHAIZA DURANT L\'ANNEE 2013',
                            ],
                            [
                                'first_name' => 'FIONONANTSOARIMALALA',
                                'last_name' => 'Hasinirina Caroline',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS FAVORISANTS DU FAIBLE POIDS DE NAISSANCE AU CENTRE HOSPITALIER DE RÉFÉRENCE RÉGIONALE D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'FIONONANTSOARIMALALA',
                                'last_name' => 'Hasinirina Caroline',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FACTEURS FAVORISANTS DU FAIBLE POIDS DE NAISSANCE AU CENTRE HOSPITALIER DE RÉFÉRENCE RÉGIONALE D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'FANERA',
                                'last_name' => 'Diamondra Malala',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'AVANTAGES DE L\'ALLAITEMENT MATERNEL EXCLUSIF AU CSB II DE BEHENJY EN 2013',
                            ],
                            [
                                'first_name' => 'ANDRIAMBOAVONJY BAKOFARANIAINA',
                                'last_name' => 'Miryam Anne',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'INDICATIONS DE L\'OPÉRATION CÉSARIENNE PROGRAMMÉE AU CENTRE HOSPITALIER DE RÉFÉRENCE RÉGIONALE D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'RATSIMBAZAFY',
                                'last_name' => 'Hary Fenitra',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'COMPLICATION DE L\'HYPERTENSION ARTERIELLE PENDANT LA GROSSESSE DANS LE SERVICE DE MATERNITE DU CHRR D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'NAMBININTSOA',
                                'last_name' => 'Marie Nadia',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'RÉFLEXION SUR LE VIH/SIDA CHEZ LES JEUNES DE 18 À 30 ANS AU CHRR VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RAHARIVELONIAINA',
                                'last_name' => 'Zo Solofomandimby',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'MEFAITS DU TABAC SUR LA GROSSESSE DANS DEUX SITES DIFFERENTES EN 2013',
                            ],
                            [
                                'first_name' => 'RAZAFISOAMAHANDRY',
                                'last_name' => 'Santatra Faneho',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'L\'INTERRUPTION VOLONTAIRE DE LA GROSSESSE CHEZ LES ADOLESCENTS DE 11 À 19 ANS DU CHU FIANARANTSOA EN 2013',
                            ],
                            [
                                'first_name' => 'RASOAHITA',
                                'last_name' => 'Merie',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'L\'AVORTEMENT DANS LE CENTRE HOSPITALIER DE REFERENCE REGIONALE DU SERIVCE MATERNITE ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'RATSIMBARISON Nomenjanahary',
                                'last_name' => 'Minoarivola',
                                'parcours' => 'Sage femme',
                                'memory_title' => 'FREQUENTATION DE LA CONSULTATION PRENATALE AU CENTRE DE LA SANTE DE BASE DE VINANINKARENA EN 2013',
                            ],
                            [
                                'first_name' => 'RAKOTOARISON',
                                'last_name' => 'Hariniaina Sarobidy',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ENQUETE EPIDEMIOLOGIQUE DE LA MALNUTRITION DES ENFANTS 6 À 59 MOIS À BEFELATANANA EN 2013',
                            ],
                            [
                                'first_name' => 'RATSIMBARIMANANA',
                                'last_name' => 'Anjara Fenosoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATION DE L\'HYPERTENSION ARTERIELLE DANS LE SERVICE MEDECINE NON PAYANTE DE LA CHRR D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'FANOMEZANTSOA',
                                'last_name' => 'Manitriniaina Vatosoa Sarobidy',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SOINS D\'URGENCE DES COMATEUX AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DE VAKINANKARATRA EN 2013',
                            ],
                            [
                                'first_name' => 'RAKOTOARISOA',
                                'last_name' => 'Sandra Faliavo',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INDICATION ET SURVEILLANCE D\'UNE TRANSFUSION SANGUINE DANS LE SERVICE D\'URGENCE CHRR DU VAKINANKARATRA EN 2013 ',
                            ],
                            [
                                'first_name' => 'RAMERIVONY',
                                'last_name' => 'Henintsoa Mihaino Antso Arikalila Sabatine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEUR DETERMINANT DE TENTATIVE DE SUICIDE AU SERVICE URGENCE AU CENTRE HOSPITALIER VAKINANKARATRA EN 2013',
                            ],
                            [
                                'first_name' => 'RASOLOHARINIANA',
                                'last_name' => 'Victorine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RÔLE INFIRMIER AU PRÉVENTION DE L\'HTA CHEZ LES SUJETS DE 35 À 50 ANS AU CSB 2 ANDRANOMANELATRA EN 2013',
                            ],
                            [
                                'first_name' => 'RANALA',
                                'last_name' => 'Miarimanitra Jediael Sandrah',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'COMPLICATIONS DE L\'INTOXICATION ÉTHYLIQUE AIGÜE AU SERVICE \'ACCEUIL - TRIAGE - URGENCE DU CHRR D\'ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'RAKOTOARISON',
                                'last_name' => 'Miora Felantsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'IMPACT DE LA SURCHARGE DE TRAVAIL DES INFIRMIERS DANS LE SERVICE D\'URGENCE DU CHRR ANTSIRABE EN 2014',
                            ],
                            [
                                'first_name' => 'RAZAFINJANAHARY',
                                'last_name' => 'Elimanitra Bernadette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES FACTEURS DE RISQUES DES ESCARRES AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DU VAKINANKARATRA PENDANT L\'ANNEE 2013',
                            ],
                            [
                                'first_name' => 'RANDRIANIRINA SOLONOMENJANAHARY',
                                'last_name' => 'Edmondine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'STRESS CHEZ LES PATIENTS ACCIDENTES AU SERVICE ATU DU CHU FIANARANTSOA',
                            ],
                            [
                                'first_name' => 'ANDRIAMIAKADAZA',
                                'last_name' => 'Sodifafana Herilaza',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRISE EN CHARGE D\'UN ACCIDENT VASCULAIRE CEREBRALE AU SERVICE ATUR CHRR ANTSIRABE DURANT L\'ANNEE 2013',
                            ],
                            [
                                'first_name' => 'RAHERIMAMPIONONA SOLOLALAINA',
                                'last_name' => 'Aimée Mariane',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREVENTION DE LA MALNUTRITION DES ENFANTS DE 6-59 MOIS AU SERVICE PEDIATRIE CHRR ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'VOAFIDIMAHENINA',
                                'last_name' => 'Zo Miaina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ROLE DE L\'INFRIMIER(E) FACE A LA CRISE CONVULSIVE CHEZ LES ANFANTS DE 0 A 59 MOIS',
                            ],
                            [
                                'first_name' => 'RANOROHATRA',
                                'last_name' => 'Tsinjo Fanantenana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'TRAUMATISMES CRANIENS DUS A UN ACCIDENT DE CIRCULATION DANS LE SERVICE D\'URGENCE AU CRR ANTSIRABE',
                            ],
                            [
                                'first_name' => 'ANDRIANTIANA',
                                'last_name' => 'Andompitiavana Harisoa Albert',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DIAGNOSTIQUE ET PRISE EN CHARGE D\'UN ETAT DE CHOC AU CHRR VAKINANKARATRA EN 2013',
                            ],
                            [
                                'first_name' => 'RANDRIANIRINA',
                                'last_name' => 'Mamaitina Emma',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREVENTION DE LA DESHYDRATATION AIGUE AU SERVICE DE PEDIATRIE AU CHRR ANTSIRABE DURANT L\'ANNEE 2012',
                            ],
                            [
                                'first_name' => 'RAVONIMANJATO',
                                'last_name' => 'Anjarasoa Miray',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'SERVICE DE SOINS INTENSIFS DU CHRR ANTSIRABE: ASSURANCES DES SOINS DISPENSES AUX PATIENTS EN 2013',
                            ],

                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [

                             [
                                'first_name' => 'RAHARINIRINA',
                                'last_name' => 'Fetraniaina Nadia',
                                'parcours' => 'Theologie',
                                'memory_title' => 'LES PRATIQUES DE LA PUBLICITE A MADAGASCAR : CAS DE LA PUBLICITE TELEVISEE',
                            ],
                            [
                                'first_name' => 'FALY ANDRIAMIHAJA',
                                'last_name' => 'Jean Roger',
                                'parcours' => 'Theologie',
                                'memory_title' => 'IMPACT OF THE COMMUNICATION STRATEGY OF THE LEADERSHIP IN THEIR EFFECTIVENESS AS LEADER AT ROVA COOPERATIVE',
                            ],
                            [
                                'first_name' => 'RAZAFINANDRASANA',
                                'last_name' => 'Jean Martin',
                                'parcours' => 'Theologie',
                                'memory_title' => 'AN ACTIVE DISTRICT RADIO PRESENTER',
                            ],
                            [
                                'first_name' => 'RAMONJAMANANA',
                                'last_name' => 'Ny Aina Ramambason',
                                'parcours' => 'Theologie',
                                'memory_title' => 'THE ROLE OF THE MAGAZINE INDUSTRIES IN ORDER TO PROMOTE FAIR AND FREE ELECTIONS IN MADAGASCAR',
                            ],
                            [
                                'first_name' => 'RAKOTOVAO',
                                'last_name' => 'Ninjanahary Meola',
                                'parcours' => 'Theologie',
                                'memory_title' => 'UTILISATION DE L\'APPLICATION FACEBOOK ET MESSENGER POUR AMELIORER LES ETUDES ET LA COMMUNICATION SUR LA RELATION DANS LE DEPARTEMENT DE COMMUNICATION DE L\'UNIVERSITE ADVENTISTE ZURCHER',
                            ],
                            [
                                'first_name' => 'BOTOARISON',
                                'last_name' => 'Denis',
                                'parcours' => 'Theologie',
                                'memory_title' => 'CORRELATION ENTRE COMMUNICATION ET LE FAMADIAHANA DANS LA REGION DU VAKINAKARATRA',
                            ],
                            [
                                'first_name' => 'RAVELOTAHIANA',
                                'last_name' => 'Vololomisetra',
                                'parcours' => 'Theologie',
                                'memory_title' => 'L\'ECOUTE DANS UNE ENTREPRISE, EXEMPLE LE LYCEE PRIVEE ADVENTISTE JULIEN RAMAMONJISOA',
                            ],

                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2013,
                 'name' => 'URIM',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [

                            [
                                'first_name' => 'RAMAMONJY',
                                'last_name' => 'Rija Raymond',
                                'parcours' => 'Management',
                                'memory_title' => 'INSUFFISANCE DE PERSONNEL POUR FAIRE LE SUIVI DU COMPTE DES TIERS AU SEIN DE LA SOCIETE BIBLIQUE MALGACHE"',
                            ],
                            [
                                'first_name' => 'RAHOLIARIMANANA',
                                'last_name' => 'Tabita',
                                'parcours' => 'Management',
                                'memory_title' => 'IMPLANTATION DE NOUVEAU PROJET DE LOTISSEMENT POUR LA SOCIETE GENIEMETRIS S.A',
                            ],
                            [
                                'first_name' => 'RAHARIVONY',
                                'last_name' => 'Sylvie',
                                'parcours' => 'Management',
                                'memory_title' => 'AMELIORATION DU SERVICE CLIENTELE DE L\' AGENCE BOA-ANTSIRANANA',
                            ],
                            [
                                'first_name' => 'ANDRIAMIHAFY',
                                'last_name' => 'Sabbathine',
                                'parcours' => 'Management',
                                'memory_title' => 'AMELIORATION DE LA GESTION DES TACHES AU SEIN DE L\'AGENCE NATIONAL D\'APPUI AU LOGEMENT ET A L\'HABITAT SOANIERANA',
                            ],
                            [
                                'first_name' => 'BENJANIRINA',
                                'last_name' => 'Rado Elia',
                                'parcours' => 'Management',
                                'memory_title' => 'INSUFFISANCE DE MOTIVATION DU PERSONNEL DE LA MAISON D\'EDITION ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RANDRIAMAHENINA',
                                'last_name' => 'Antonio Stallone',
                                'parcours' => 'Management',
                                'memory_title' => 'LE COUT ELEVE DE L\'EXPLOITATION CHROMITE AU SEIN DE LA SOCIETE KRAOMA ANDRIAMENA',
                            ],
                            [
                                'first_name' => 'RANDRIANAVALONA',
                                'last_name' => 'Joslain',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'AMELIORATION DE LA COMMUNICATION ENTRE ADHERENTS ET LE SMIA',
                            ],
                            [
                                'first_name' => 'SOLOHASINA',
                                'last_name' => 'Fabienne',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'AMELIORATION DE LA TENUE DE LA COMPTABILITE DES ADHERENTS AU SEIN DU CGA VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'TOLOTRINIAINA',
                                'last_name' => 'Sandra N.',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'AMELIORATION DE LA METHODE DE TRAVAIL COMPTABLE AU SEIN DE LA SOCIETE SERVICE PLUS ET SECURITE (SPS)',
                            ],
                            [
                                'first_name' => 'RASOAZANAMALALA',
                                'last_name' => 'Mirana Andoniaina',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'AMELIORATION DE TRAVAIL COMPTABLE AU SEIN DE L\'ORGANISATION DE L\ÁDRA MADAGASCAR',
                            ],
                            [
                                'first_name' => 'RAJAONALIFAITRA',
                                'last_name' => 'Sandratana',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'INSUFFISANCE DE FINANCEMENT EN INVESTISSEMENT AU DRDR ALAOTRA MANGORO',
                            ],
                            [
                                'first_name' => 'RAMAMONJISOA',
                                'last_name' => 'Roger',
                                'parcours' => 'Management',
                                'memory_title' => 'MAISON D\'EDITION ADVENTISTE REORGANISATION DE LA GESTION DE STOCK',
                            ],
                            [
                                'first_name' => 'RAVONINJATOVO',
                                'last_name' => 'Herisoanandrianina',
                                'parcours' => 'Management',
                                'memory_title' => 'AMELIORATION DE LA GESTION DES RESSOURCES HUMAINES AU CENTRE HOSPITALIER DE SOAVINANDRIANA',
                            ],
                             [
                                'first_name' => 'RAZAFINDRAKOTO',
                                'last_name' => 'Dimisoa Herinirindra',
                                'parcours' => 'Management',
                                'memory_title' => 'L\'AMELIORATION DE L\'APPROVISIONNEMENT EN PRODUITS MEDICAUX DU SMIA-NG',
                            ],
                            [
                                'first_name' => 'RABESON',
                                'last_name' => 'Rindratiana',
                                'parcours' => 'Management',
                                'memory_title' => 'AMELIORATION DE LA GESTION DES OPERATIONS COURANTES AU SEIN DE LA DMI',
                            ],
                            [
                                'first_name' => 'RAVONIMANJATO',
                                'last_name' => 'Onintsoa',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'MANQUE DE PERSONNEL AU NIVEAU DE LA FINANCE ET COMPTABILITE',
                            ],
                            [
                                'first_name' => 'RANDRIANARISOA',
                                'last_name' => 'Nalimbola Tokihery',
                                'parcours' => 'Finance et Comptabilité',
                                'memory_title' => 'AMELIORATION DE LA COLLECTION DES DIMES ET OFFRANDES AU SEIN DE LA MISSION REGIONAL DE MAHAJANGA',
                            ],
                            [
                                'first_name' => 'ANDRIAMITAHANTSOA',
                                'last_name' => 'Mampionona René',
                                'parcours' => 'Management',
                                'memory_title' => 'L\'INSUFFISANCE DU CONTROLE INTERNE DANS LE SERVICE COMPTABILITE',
                            ],
                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'RAKOTOARIMALALA',
                                'last_name' => 'Fiononana A.',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE SALUT',
                            ],
                            [
                                'first_name' => 'RASOLOFOARILALA',
                                'last_name' => 'Christian',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EVOLUTION DE LA MUSIQUE DANS LA BIBLE',
                            ],
                            [
                                'first_name' => 'HERIMALALA',
                                'last_name' => 'Narda Miel',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE RETOUR DE CHRIST',
                            ],
                            [
                                'first_name' => 'RAKOTOARIJAONA',
                                'last_name' => 'Mamy',
                                'parcours' => 'Théologie',
                                'memory_title' => 'BIOGRAPHIE DE JACQUES RATSIMBASON : UN VERITABLE PIONNER DANS LE MILIEU ADVENTISTE MALGACHE',
                            ],
                            [
                                'first_name' => 'CRISPIN',
                                'last_name' => 'Randriamihaingo',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ACTUALISATION D ELA LOI DE L ANCIEN TESTAMENT',
                            ],
                            [
                                'first_name' => 'RANDRIANTSALAMA',
                                'last_name' => 'Tahiriniaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA TOUR DE BABEL : L ORIGINE DES LANGUES ET L ORIGINE DE TOUTES LES NATIONS',
                            ],


                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [
                             [
                                'first_name' => 'RALAMBOSON',
                                'last_name' => 'Iavoniaina Mélodie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'STRESS ET MALADIE PSYCHOSOMATIQUE EN SERVICE POLYCLINIQUE MEDECINE ANTSIRABE EN 2012',
                            ],
                            [
                                'first_name' => 'RAMAROJAONANIAINA',
                                'last_name' => 'Volanirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PRATIQUE DE PANSEMENT ET RISQUE INFECTIEUX AU SERVICE DE CHIRUGIE ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'RAZAFIHARIMALALA',
                                'last_name' => 'Nadia Daurine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS DE LA DIARRHEE AU SERVICE PEDIATRIE ANTSIRABE EN 2011-2012',
                            ],
                            [
                                'first_name' => 'RASOAMANAMPIARIVELO',
                                'last_name' => 'M. Mamy Lalaina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'REFLEXION SUR LE LAVAGE DES MAINS AU SERVICE CHIRURGIE ANTSIRABE EN 2012',
                            ],
                            [
                                'first_name' => 'RAZAFIMBOLOLONA',
                                'last_name' => 'Clara',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'RELATION SOIGNANT-SOIGNE AU SERVICE DES MALADIES RESPIRATOIRES ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'ANDRIAMBOAVONJY',
                                'last_name' => 'Maminiaina Arilala Daniella',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS DE L\'ASTHME AU SERVICE DE MALADIES RESPIRATOIRES ANTSIRABE DE 2009 A 2011',
                            ],
                            [
                                'first_name' => 'ANDRIANANTENAINA',
                                'last_name' => 'Mamonjy Herisoa Fanirina Hanitriniala',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'ROLES INFIRMIERS ET SATISFACTIONS DES PATIENTS AU SERVICE MEDECINE ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'BERANTOSON',
                                'last_name' => 'Solofonomenjanahary Tasiana',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES FACTEURS DETERMINANTS DE L\'AVC DU 2011-2012 AU SERVICE DE REANIMATION DU CHRR D\'ANTSIRABE',
                            ],
                            [
                                'first_name' => 'BEZON',
                                'last_name' => 'Hariniaina Rosà Cyprienne',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PREVENTION DU DIABETE AU SERVICE POLYCLINIQUE DU CENTRE HOSPITALIER DE REFERENCE REGIONAL DU VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'FETRANIRINA',
                                'last_name' => 'Tojosoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'INTOXICATION AIGUE: REFLEXION SUR LE LAVAGE GASTRIQUE DANS LE SERVICE DES URGENCES ANTSIRABE EN 2012',
                            ],
                            [
                                'first_name' => 'RAHELIARISOA',
                                'last_name' => 'Bakolinirina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA REFEXION SUR LA GESTION DES DECHETS AU CHRR ANTSIRABE EN 2013',
                            ],
                            [
                                'first_name' => 'RAHERILANTO',
                                'last_name' => 'Emma Zoé',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS D EL\'HEMORRAGIE DIGESTIVE HAUTE D\'O.UGD VUE AU CHRR VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'TATA BARA TAHINTSOA',
                                'last_name' => 'Randriampamelona Fernancia',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS FRACTURE DE L\'AVANT BRAS VUE AU CHIRURGIE DU CHRR ANTSIRABE EN 2009-2011',
                            ],
                            [
                                'first_name' => 'RAFANOMEZANTSOA',
                                'last_name' => 'Vololoniaina Aimée',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS DES CRISES CONVULSIVES CHEZ ENFANTS DE 0 A 5 ANS AU SERVICE PEDIATRIE D\'ANTSIRABE',
                            ],
                            [
                                'first_name' => 'RADAMANANA',
                                'last_name' => 'Rakotonorina',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'HYPERTENSION ARTELIELLE ET LE TAUX DE MORTALITE AU CHRR DU VAKINANKARATRA: FACTEURS DETERMINANTS EN 2011-2012',
                            ],


                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2012,
                'name' => 'SHINE & STAR',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [
                               [
                                'first_name' => 'RANDRIANANTENAINA',
                                'last_name' => 'Jean Paul',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'GESTION DE PERSONNEL',
                            ],
                            [
                                'first_name' => 'ANDRIAMASY',
                                'last_name' => 'Rantsana Mahery',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'INVENTORY MATERIAL INFORMATICS',
                            ],
                            [
                                'first_name' => 'MAZAVA',
                                'last_name' => 'Nantenaina Salomon',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'GESTION INTERNAT',
                            ],
                            [
                                'first_name' => 'RAZAFINJATOVO Monier Fanomezantsoa, RAKOTOMAMONJY Naly Ambinintsoa, RANDRIANANDRASANA Voary Nambinina',
                                'last_name' => '---',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'SITE WEB POUR UAZ',
                            ],
                            [
                                'first_name' => 'RABEARISOA',
                                'last_name' => 'Fanomezanjanahary Hery Ny Aina',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'RESERVATION HOTEL',
                            ],
                            [
                                'first_name' => 'RAJARISON',
                                'last_name' => 'Faniry Mick Michel',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'LYCEE AVENIR',
                            ],
                            [
                                'first_name' => 'TOLOJANAHARY',
                                'last_name' => 'Ony Andoniaina',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'STOCK MANAGEMENT SYSTEM',
                            ],

                              [
                                'first_name' => 'RAMAROSON',
                                'last_name' => 'Tsaina Narindra Moïse',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'A SYSTEM SOFTWARE PROJECT',
                            ],
                            [
                                'first_name' => 'RINDRANIAVO',
                                'last_name' => 'Mahery',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'GESTION DU PERSONNEL',
                            ],
                            [
                                'first_name' => 'RANDRIANARISOA',
                                'last_name' => 'Tsirialimanjaka',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'INSCRIPTION EN LIGNE',
                            ],
                            [
                                'first_name' => 'ANDRIAMASY',
                                'last_name' => 'Rantsana Mahery',
                                'parcours' => 'GENIE LOGICIEL',
                                'memory_title' => 'INVENTORY MATERIAL INFORMATICS',
                            ],


                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [
                             [
                                'first_name' => 'RAKOTOMAMONJY',
                                'last_name' => 'Minah Helisoa',
                                'parcours' => 'BBA',
                                'memory_title' => 'MICRO-FINANCE BANK\'NTSIKA: MOYENS POUR CONQUERIR UNE CLIENTELE',
                            ],
                            [
                                'first_name' => 'MALALATIANA',
                                'last_name' => 'Angelina Edson',
                                'parcours' => 'BBA',
                                'memory_title' => 'CONTRIBUTION A L\'AMELIORATION DU MANAGEMENT DE LA JIRAMA 67HA POUR SA SURVIE',
                            ],
                            [
                                'first_name' => 'RAZAFINDRABESIAKY',
                                'last_name' => 'Jobass Andriamaholison',
                                'parcours' => 'BBA',
                                'memory_title' => 'AMELIORATION DE LA SUPERVISION DU PERSONNEL',
                            ],
                            [
                                'first_name' => 'RAJAONERA',
                                'last_name' => 'Lanto Narindranjanahary',
                                'parcours' => 'BBA',
                                'memory_title' => 'PACK SALARIA UN SERVICE BANCAIRE CHEZ BOA-MADAGASCAR',
                            ],
                            [
                                'first_name' => 'RAKOTOARIMANANA',
                                'last_name' => 'Tojoharijaona',
                                'parcours' => 'BBA',
                                'memory_title' => 'AMELIORATION DE LA COMPETENCE DU PERSONNEL DE LA SOCIETE SPEED EN MATIERE DE GESTION DES TACHES',
                            ],
                            [
                                'first_name' => 'KATHANY',
                                'last_name' => 'Amed Hajasoa',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DES RESSOURCES HUMAINES DE L\'ASECNA',
                            ],
                            [
                                'first_name' => 'ZAFARY',
                                'last_name' => 'Lenzi Johnson',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DE LA TRESORERIE AU SEIN DE LA SOCIETE AQUAMAS',
                            ],
                            [
                                'first_name' => 'RAFALINIONY',
                                'last_name' => 'Herimamy',
                                'parcours' => 'BBA',
                                'memory_title' => 'MANQUE DE PERSONNEL AU SEIN DE CANAL + MAJUNGA',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAMANANA',
                                'last_name' => 'Ny Ando F.',
                                'parcours' => 'BBA',
                                'memory_title' => 'PROBLEME EN APPROVISIONEMENT DE MATIERES PREMIERES',
                            ],
                            [
                                'first_name' => 'RANDRIAMAMONJY',
                                'last_name' => 'Harison Tiana Armel',
                                'parcours' => 'BBA',
                                'memory_title' => 'SYSTEME DE COMPTABILITE DE L\'OFFICE REGIONALE DE NUTRITION MAHAJANGA',
                            ],
                            [
                                'first_name' => 'RAFIDIMANANA',
                                'last_name' => 'Ainasoa Nomena',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DES ENTREES ET DES SORTIES DE FONDS AU SEIN DE LA JI.RA.MA SAMBAVA',
                            ],
                            [
                                'first_name' => 'RABARISON',
                                'last_name' => 'Oliva Miarinomentsoaniaina Rebecca',
                                'parcours' => 'BBA',
                                'memory_title' => 'GESTION DES DOCUMENTS DE L\'ENTREPRISE',
                            ],
                            [
                                'first_name' => 'ANDRIAMIAKATRA',
                                'last_name' => 'Fiflaliana Harivelo',
                                'parcours' => 'BBA',
                                'memory_title' => 'OPTIMISATION DU RENDEMENT DU DEPARTEMENT STRATEGIE & MARKETING TELMA MVOLA',
                            ],
                            [
                                'first_name' => 'ANDRIAMAMBOLA',
                                'last_name' => 'Gloria Capriski',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DE STOCK AU SEIN DU GROUPE " VIDY VAROTRA "',
                            ],

                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [
                            [
                                'first_name' => 'MBOLATIANA',
                                'last_name' => 'David Tsilavina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA BASE DE LA VIE DE L HUMANITE, ETUDE PSYCHOLOGIQUE DES ENFANTS DE 0 A 12 ANS',
                            ],
                            [
                                'first_name' => 'RAKOTONIRINA',
                                'last_name' => 'A. Delphin',
                                'parcours' => 'Théologie',
                                'memory_title' => '"LE JOUR DU SEIGNEUR" (JUGEMENT)',
                            ],
                            [
                                'first_name' => 'ANDRIAMPARAHERY',
                                'last_name' => 'Jamina',
                                'parcours' => 'Théologie',
                                'memory_title' => '"HAGIATA" SANCTUAIRE CELESTE',
                            ],
                            [
                                'first_name' => 'RADIMBISOA',
                                'last_name' => 'Marc',
                                'parcours' => 'Théologie',
                                'memory_title' => 'TENTATION ET L EPREUVE DANS LE LIVRE DE JACQUES',
                            ],
                            [
                                'first_name' => 'RAKOTOARIMINO',
                                'last_name' => 'Norwin',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EDUCATION DE LA JEUNESSE ADVENTISTE DE LA FEDERATION DE MADAGASCAR CENTRE (F.M.C)',
                            ],
                            [
                                'first_name' => 'HARINJATOVO',
                                'last_name' => 'Andrinirina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA JUSTICE DE DIEU',
                            ],
                            [
                                'first_name' => 'RANDRIANJATOVO',
                                'last_name' => 'Herintsoa André',
                                'parcours' => 'Théologie',
                                'memory_title' => 'A LA LUMIERE DE LA CROIX',
                            ],
                            [
                                'first_name' => 'THOMAS',
                                'last_name' => 'Doanne Melliane',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA CROISSANCE DE L EGLISE',
                            ],
                            [
                                'first_name' => 'DIDIER EDOUARD',
                                'last_name' => 'Yannick Rivet',
                                'parcours' => 'Théologie',
                                'memory_title' => 'THE INFLUENCE OF THE MEDIA ON THE SPIRITUALITY OF ADVENTIST YOUTH IN MAURITUS',
                            ],
                            [
                                'first_name' => 'RALAHIFALIMANANA',
                                'last_name' => 'Nirina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'DIEU DANS LA REGION DE MENABE',
                            ],
                            [
                                'first_name' => 'RANJORO',
                                'last_name' => 'Tonganomenjanahary Gerard',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE JEUNE QUE SIGNIFIE-T-IL DANS LA VIE D UN CHRETIEN',
                            ],
                            [
                                'first_name' => 'JAOVAVY',
                                'last_name' => 'Fabrice',
                                'parcours' => 'Théologie',
                                'memory_title' => '"REVEIL ET REFORME" BESOIN URGENT DE L EGLISE',
                            ],
                            [
                                'first_name' => 'CHARLES',
                                'last_name' => '',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA DIVINITE DU CHRIST DANS L EPITRE AUX HEBREUX',
                            ],
                            [
                                'first_name' => 'RANDRIANTSALAMA',
                                'last_name' => 'Sitraka Michael',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L AMOUR DE DIEU DANS LA PENTATEUQUE',
                            ],
                            [
                                'first_name' => 'RAKOTONDRABE',
                                'last_name' => 'Ny Ambinintsoa Rado',
                                'parcours' => 'Théologie',
                                'memory_title' => 'MARTIN LUTER ET LA REFORME',
                            ],
                            [
                                'first_name' => 'RAZAFINDRAMISY',
                                'last_name' => 'Jean Désilas',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE MINISTERE PROPHETIQUE D ELLEN GOLD WHITE',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAFARA',
                                'last_name' => 'Onja Faniry',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ORIGINE ET DEVELOPPEMENT DU DOCTRINES ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RATSIMBANIRINA',
                                'last_name' => 'Christan',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES VETEMENTS DANS LA PENTATEUQUE',
                            ],
                            [
                                'first_name' => 'ANTOANDRONIAINA',
                                'last_name' => 'Jacquinot',
                                'parcours' => 'Théologie',
                                'memory_title' => 'GUNE KAI EKKLESIA (FEMME ET EGLISE)',
                            ],
                            [
                                'first_name' => 'LEIMARO',
                                'last_name' => 'Jean ELodie',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES SALUTATIONS DE PAUL',
                            ],
                            [
                                'first_name' => 'RANAIVO',
                                'last_name' => 'Vololoniaina Christianne',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA JEUNESSE ET L AMOUR',
                            ],
                            [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Maherinarivo',
                                'parcours' => 'Théologie',
                                'memory_title' => 'DIVORCE : CAUSE ET CONSEQUENCE',
                            ],


                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [

                             [
                                'first_name' => 'BELLE',
                                'last_name' => 'Annie',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES SOINS INFIRMIERS: DIFFICULTES DE LA COMMUNICATION EN SERVICE DE PEDIATRIE',
                            ],
                            [
                                'first_name' => 'RAMAHARIVO',
                                'last_name' => 'Miora Henintsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PLACE DU PREMIER LEVER DANS LA PREVENTION DES COMPLICATIONS PULMONAIRES POST-OPERATOIRES EN CHIRURGIE DIGESTIVE DANS LE SERVICE DE REANIMATION CHIRURGICALE DU CHU/JRA',
                            ],
                            [
                                'first_name' => 'FARANIRINA',
                                'last_name' => 'VICTORIA',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'NEUROCYSTICERCOSE ET FACTEURS FAVORISANTS DANS LE CENTRE HOSPITALIER UNIVERSITAIRE FIANARANTSOA DURANT L\'ANNEE 2011 ',
                            ],
                            [
                                'first_name' => 'RANDRIAMANJAKA',
                                'last_name' => 'Tojo Bienvenu',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS LA MORTALITE INFANTILE AU SERVICE DE PEDIATRIE DU CHU FIANARANTSOA',
                            ],
                            [
                                'first_name' => 'RANARIVELO',
                                'last_name' => 'Tahina Fenohery',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA REALITE SUR LA PREVENTION DES INFECTIONS AU CENTRE HOSPITALIER DE REFERENCE REGIONAL DE VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'SOLONOMENJANAHARY',
                                'last_name' => 'Maminirina Régine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'DUREE DE SEJOUR D\'HOSPITALISATION ET PREVENTION DES INFECTIONS AU CENTRE HOSPITALIER UNIVERSITAIRE DE FIANARANTSOA',
                            ],
                            [
                                'first_name' => 'RANDRIANTSOAVINARIVO',
                                'last_name' => 'Lalaina Hoséa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'L\'ALCOOLISME ET LES FACTEURS FAVORISANTS',
                            ],
                            [
                                'first_name' => 'TAHIANJANAHARY',
                                'last_name' => 'Louisette',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LA PREVENTION D\'ESCARRE AU SERVICE DE SOINS INTENSIFS DU CHRR DU VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RAKOTOARISOA',
                                'last_name' => 'Nambininjanahary',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'LES FACTEURS FAVORISANT LA TUBERCULOSE PULMONAIRE: LA REALITE AU CHD 2 D\'AMBATOLAMPY',
                            ],
                            [
                                'first_name' => 'RAKOTONIRINA',
                                'last_name' => 'Voahangiarivelo',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PESTE, PERSISTE ENCORE EN CE TROISIEME MILLENAIRE DU ZANAKAMBONY D\'ANTSIRABE 2',
                            ],
                            [
                                'first_name' => 'TANTELY NILAINA',
                                'last_name' => 'Sambatra Navalona',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'EVALUATION DES ACTIVITES ES MATRONES FORMES DU SECTEURS SANITAIRE D\'AMBOHIMANDROSO GARA',
                            ],
                            [
                                'first_name' => 'RAVELOHARINORO',
                                'last_name' => 'Bakoliherilandy Marie Eliane',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'CONTRACEPTIFS ORAUX DANS LE CSB2 D\'ANTANIMANDRY DURANT L\'ANNEE 2011',
                            ],
                            [
                                'first_name' => 'RAVOLOLONTSOA',
                                'last_name' => 'Léa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS FAVORISANTS DU PALUDISME IMPORTE DANS LE CENTRE HOSPITALIER DU DISTRICT D\'ANTANIFOTSY EN 2011',
                            ],
                            [
                                'first_name' => 'ZELIMA',
                                'last_name' => 'Anne Claudine',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'UTILISATION DU DIU TCU 380 A AU CSB2 D\'ANDRANOMANELATRA',
                            ],
                            [
                                'first_name' => 'RABEHAJAFOMBA',
                                'last_name' => 'Miora Henintsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'PARTICULARITES DE LA CONSTIPATION DANS LA MALADIE DE HIRSCHSPRUNG: PLACE DE L\'EXAMEN CLINIQUE AU SERVICE VISCERALE INFANTILE',
                            ],
                            [
                                'first_name' => 'RAZANANIVO',
                                'last_name' => 'Fenitra Henintsoa',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'FACTEURS DETERMINANTS DE LA MALNUTRITION DES ENFANTS DE 0-5 ANS AU CRENI ANTSIRABE',
                            ],
                            [
                                'first_name' => 'RAVONINJATOVO',
                                'last_name' => 'Miantrasoa Sitraka',
                                'parcours' => 'Infirmière',
                                'memory_title' => 'HYDROCEPHALIE DE L\'ENFANT: FACTEURS FAVORISANTS AU SERVICE NEUROCHIRURGIE DU CENTRE HOSPITALIER UNIVERSITAIRE FIANARANTSOA',
                            ],

                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2011,
                'name' => 'ONYX',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [

                             [
                                'first_name' => 'RAZAFINDRABE',
                                'last_name' => 'Andrianantenaina',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'GESTION DE STOCK',
                            ],
                            [
                                'first_name' => 'MAZAVA',
                                'last_name' => 'Rosa Emilienne',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'SPARROW',
                            ],
                            [
                                'first_name' => 'TAFITARISON',
                                'last_name' => 'Herinasoavina Narindra',
                                'parcours' => 'Développement Web',
                                'memory_title' => 'STUDENT INFORMATION SYSTEM',
                            ],

                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [
                            [
                                'first_name' => 'RANDRIANARILALA',
                                'last_name' => 'Safidy',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DES FLUX FINANCIERS AUS EIN DE L\'ELYSEE COURTAGE',
                            ],
                            [
                                'first_name' => 'RAFALIARIVO',
                                'last_name' => 'Norah',
                                'parcours' => 'BBA',
                                'memory_title' => 'AMELIORATION DU SERVICE AU NIVEAU DE L\'ADMINISTRATION DU PERSONNEL (SOCIETE COMMERCIALE LAITERE)',
                            ],

                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                             [
                                'first_name' => 'RALAIVAO',
                                'last_name' => 'Hanginiaina Emynorane',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA CIRCONCISION DANS LE SUD-OUEST DE MADAGASCAR',
                            ],

                            [
                                'first_name' => 'RAFALINIONY',
                                'last_name' => 'Tahinanjaka Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'CAUSE DU REFROIDISSEMENT ET STRATEGIE DE CONSERVATION DES MEMBRES',
                            ],
                            [
                                'first_name' => 'RAOELIARISON',
                                'last_name' => 'Jacques',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA SEXUALITE DANS LA BIBLE',
                            ],
                            [
                                'first_name' => 'RANDRIAMAHEFARISON',
                                'last_name' => ' Nirina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'RELATION INDISSOCIABLE ENTRE LA DIME ET LA SAINTE CENE',
                            ],
                            [
                                'first_name' => 'HERIMANANA',
                                'last_name' => 'Fabrice Biendonné',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES CHRETIENS FACE A LA REALITE POLITIQUE DANS LES PAYS EN VOIE DE DEVELOPPEMENT(CAS DE MADAGASCAR)',
                            ],
                            [
                                'first_name' => 'RAKOTOMANGA',
                                'last_name' => 'Elysé Radolalaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'APOSTASY',
                            ],
                            [
                                'first_name' => 'RASOANAIVO',
                                'last_name' => 'Andriantsoa Tojoson',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE CHEMINEMENT CHRETIEN SE REFERANT AU VOYAGE DU PEUPLE D ISRAEL DE L EGYPTE VERS LE CANAAN',
                            ],
                            [
                                'first_name' => 'BEMINJARA',
                                'last_name' => 'Florent',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE MARIAGE, DIVORCE ET LE REMARIAGE',
                            ],
                            [
                                'first_name' => 'RAKOTONJANAHARY',
                                'last_name' => 'Ando',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE RANOMIKETRIKA A NANOHAZANA',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [




                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2010,
                'name' => 'LIGHT',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [
                            [
                                'first_name' => 'RAHARIVOLOLONA',
                                'last_name' => 'Fenoherinjanahary Johnson',
                                'parcours' => 'BBA',
                                'memory_title' => 'CONQUETE ET FIDELISATION DE CLIENTS',
                            ],
                            [
                                'first_name' => 'RAZAKAMANANA',
                                'last_name' => 'Holy Diamondra Henintsoa',
                                'parcours' => 'BBA',
                                'memory_title' => 'SYSTEME DE SUIVI DES ACHATS ET DU STOCK',
                            ],
                            [
                                'first_name' => 'RAKOTONANAHARY',
                                'last_name' => 'Hajaharilala Tantely Julio',
                                'parcours' => 'BBA',
                                'memory_title' => 'GESTION DE LA CLIENTELE AU SEIN DE LA CLINIQUE MEDICO-CHIRURGICAL ADVENTISTE',
                            ],
                            [
                                'first_name' => 'MAMIANDRANOROARIJAONA',
                                'last_name' => 'Tolotra',
                                'parcours' => 'BBA',
                                'memory_title' => 'AMBATONDRAZAKA GESTION DES IMPAYES SUR LES CREDITS BANCAIRES',
                            ],
                            [
                                'first_name' => 'TOJONANDRASANA',
                                'last_name' => 'Victorien Armand',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA FLUCTUATION DU PRIX DES MATIERES PREMIERES',
                            ],
                            [
                                'first_name' => 'MEVATSARA',
                                'last_name' => 'Florentine',
                                'parcours' => 'BBA',
                                'memory_title' => 'FIDELISATION DU CLIENT',
                            ],
                            [
                                'first_name' => 'RAFANOMEZANTSOA',
                                'last_name' => 'Hajaniaina',
                                'parcours' => 'BBA',
                                'memory_title' => 'VULGARISATION DES PRODUITS D\'ASSURANCE',
                            ],
                            [
                                'first_name' => 'ANDRIANASOLO',
                                'last_name' => 'RIANASOA',
                                'parcours' => 'BBA',
                                'memory_title' => 'GESTION DE LA STRATEGIE DE COMMUNICATION DE COMPAGNIE D\'ASSURANCE ARO',
                            ],
                            [
                                'first_name' => 'RAZANAMIARISOA',
                                'last_name' => 'Tendriniana Isabelle',
                                'parcours' => 'BBA',
                                'memory_title' => 'DEVELOPPEMENT DE LA PERFORMANCE DU PERSONNEL AU SERVICE DES APPROVISIONNEMENTS DE LA JIRAMA TOAMASINA',
                            ],
                            [
                                'first_name' => 'ANDRIATOMPONIAINA',
                                'last_name' => 'Michel Mathieu',
                                'parcours' => 'BBA',
                                'memory_title' => 'POUR UNE AUGEMNETATION DU NOMBRE D\'EMPLOYE DE LA SOCIETE JIRAMA',
                            ],

                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                            [
                                'first_name' => 'RAKOTOMAMPIANINA',
                                'last_name' => 'Hery Lala',
                                'parcours' => 'Théologie',
                                'memory_title' => 'SPHERE DE LA REVELATION',
                            ],
                            [
                                'first_name' => 'RANDRIARIMANDRO',
                                'last_name' => 'Claude Martini',
                                'parcours' => 'Théologie',
                                'memory_title' => 'QUI EST L ANGE DE L ETERNEL DANS LA BIBLE',
                            ],
                            [
                                'first_name' => 'DAVIDRA',
                                'last_name' => 'Harsha Niaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES ENSEIGNEMENTS DU SANCTUAIRE',
                            ],
                            [
                                'first_name' => 'RANAIVOMANARIVO',
                                'last_name' => 'Tiarison Jose',
                                'parcours' => 'Théologie',
                                'memory_title' => 'POURQUOI L HOMME A BESOIN D UN SAUVEUR ?',
                            ],
                            [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Richard Pierre',
                                'parcours' => 'Théologie',
                                'memory_title' => 'EVANGELISATION ET SANTE',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAJAO',
                                'last_name' => 'Hajanirina Olivier',
                                'parcours' => 'Théologie',
                                'memory_title' => 'MISSION FACE TO CULTURE AND MISSIONARIES STRATEGY TO REACH PEOPLE WHERE THEY ARE',
                            ],
                            [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Haja Nirina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA SUBSTUTITION',
                            ],
                            [
                                'first_name' => 'RAZAFIMAHENINA',
                                'last_name' => 'Joseph',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA PERFECTION EST-CE POSSIBLE ICI BAS ?',
                            ],
                            [
                                'first_name' => 'RASOLOFOSON',
                                'last_name' => 'Jaspera',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE GRAND JOUR DES EXPIATIONS',
                            ],
                            [
                                'first_name' => 'RAKOTOMALALA',
                                'last_name' => 'Mijo Tsiry',
                                'parcours' => 'Théologie',
                                'memory_title' => 'MINISTERE FRUCTUEUX, EVANGELISATION EFFICACE, SAVOIR RETENIR LES MEMBRES',
                            ],
                            [
                                'first_name' => 'RASOANAIVO',
                                'last_name' => 'Lahinirina Ambinintsoa',
                                'parcours' => 'Théologie',
                                'memory_title' => 'Y A-T-IL ENCORE UNE CONTINUITE DE LA VIE APRES LA MORT ? UNE REPONSE A LA CROYANCE EN L IMMORTALITE DE L AME',
                            ],
                            [
                                'first_name' => 'RAVONINAHITRA',
                                'last_name' => 'Dimbiarivony Mickel',
                                'parcours' => 'Théologie',
                                'memory_title' => 'DISCIPLINE ECCLESIASTIQUE',
                            ],
                            [
                                'first_name' => 'VIRASSAMY',
                                'last_name' => 'Sébastien',
                                'parcours' => 'Théologie',
                                'memory_title' => 'PREPARATION AU MINISTERE PASTORAL',
                            ],
                            [
                                'first_name' => 'RABEARIZARA',
                                'last_name' => 'Patricien',
                                'parcours' => 'Théologie',
                                'memory_title' => 'DEPLOIEMENT PROGRESSIVE DES AGENTS DE SATAN DANS L APOCALIPSE 12:13',
                            ],
                            [
                                'first_name' => 'DIEDY',
                                'last_name' => 'Razaka',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA FOI, SALUT, OEUVRES',
                            ],
                            [
                                'first_name' => 'RABEMANANJARA',
                                'last_name' => 'Jean Jacques',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LEADERSHIP : LEADERS AND PROBLEMS OF POSITION',
                            ],
                            [
                                'first_name' => 'OVA RAELISON',
                                'last_name' => 'Andiranarivony Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA MUSIQUE DANS L EGLISE ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RABEMANANTSOA',
                                'last_name' => 'Hasina Lalaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'TENTATIVE DE SORTIE DE "CRISE" D EGLISE CAS DE LA FMC',
                            ],
                            [
                                'first_name' => 'RABE',
                                'last_name' => 'Anicet Lalaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'JEUNESSE ADVENTISTE ET L EVANGELISATION D AUJOURD HUI',
                            ],
                            [
                                'first_name' => 'RAHARISON',
                                'last_name' => 'Andriantsoavina Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES PREPARATIONS ET LE COEUR DU MINISTERE DE MOISE',
                            ],
                            [
                                'first_name' => 'RAJAONARISON',
                                'last_name' => 'Tsisandaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'JUSTIFICATION PAR LA FOI SELON ELLEN GOULD WHITE',
                            ],

                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2009,
                'name' => 'ORION',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [

                             [
                                'first_name' => 'ANDRIANARIJAONA',
                                'last_name' => 'Hajasoa',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA DIMINUTION DES VOLUMES DE VENTE DE LA SOCIETE LES MOULINS DE MADAGASCAR',
                            ],
                            [
                                'first_name' => 'RARIVO ANDRIAMIHARISOA',
                                'last_name' => 'Haingo Faniry',
                                'parcours' => 'BBA',
                                'memory_title' => 'BNI LA BANQUE DE LEADER',
                            ],
                            [
                                'first_name' => 'RABOANISOA',
                                'last_name' => 'Tsimoka Arifeno',
                                'parcours' => 'BBA',
                                'memory_title' => 'LA GESTION DES CHARGES SUR LES OPERATIONS IMPORTATION DE TIKO TIA',
                            ],
                            [
                                'first_name' => 'FALIMANANA',
                                'last_name' => 'Gaston',
                                'parcours' => 'BBA',
                                'memory_title' => 'LE NOMBRE LIMITE DES RESSOURCES HUMAINES AU SEIN DE LA BNI MADAGASCAR, AGENCE ANTSIRABE',
                            ],
                            [
                                'first_name' => 'RAMANAMPISOA',
                                'last_name' => 'Ravaka Mahefa',
                                'parcours' => 'BBA',
                                'memory_title' => 'L\'ORGANISATION DU TRAVAIL DANS LE DEPARTEMENT COMPTABLE ET FINANCIER DE L\'URGENCE VAKINANKARATRA',
                            ],
                            [
                                'first_name' => 'RAMIHAJANIRAINIARIMANGA',
                                'last_name' => 'Joeliarison',
                                'parcours' => 'BBA',
                                'memory_title' => 'LE PROBLEME MARKETING AU SEIN DE LA CLINIQUE MEDICO-CHIRURGICALE ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RANDRIANASOLO',
                                'last_name' => 'Daniel',
                                'parcours' => 'BBA',
                                'memory_title' => 'L\'INSUFFISANCE DE LA PUBLICITE A L\'ENDUMA',
                            ],
                            [
                                'first_name' => 'RAZAFIMAHASOLO',
                                'last_name' => 'Ambinintsao Miora',
                                'parcours' => 'BBA',
                                'memory_title' => 'UNIVERSITE ADVENTISTE ZURCHER DEPARTEMENT DE REGISTRAT',
                            ],
                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [

                          [
                                'first_name' => 'RAKOTONIAINA',
                                'last_name' => 'Jeannot',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA RESTAURATION DU MINISTERE DES PUBLICATIONS AU NIVEAU DE L ORGANISATION ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RAKOTONDRAMANANA',
                                'last_name' => 'Roland',
                                'parcours' => 'Théologie',
                                'memory_title' => 'SI DIEU EST AMOUR, POURQUOI LE DELUGE ?',
                            ],
                            [
                                'first_name' => 'RAKOTOBE',
                                'last_name' => 'Joseph Patrick',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ETRE PARFAIT SIGNIFIE-T-IL UNE VIE SANS PECHE ?',
                            ],
                            [
                                'first_name' => 'RAKOTOARISOA',
                                'last_name' => 'Jean-Luc',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE TABERNACLE, BASE DE LA VRAIE RELIGION',
                            ],
                            [
                                'first_name' => 'RABOTOVAO',
                                'last_name' => 'Nirinarivo Zarasoa',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES ENFANTS DE DIEU : PARFAITS MAIS PAS ENCORE SANS PECHE',
                            ],
                            [
                                'first_name' => 'HERIMAMINAMALALA',
                                'last_name' => 'Andry Jeannia',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA JUSTICE DE DIEU',
                            ],
                            [
                                'first_name' => 'ANDRINIAINA',
                                'last_name' => 'Jean Frédéric',
                                'parcours' => 'Théologie',
                                'memory_title' => 'L EGLISE ET L ACCOMPLISSEMENT DE SA MISSION',
                            ],
                            [
                                'first_name' => 'ANDRIAMIARINTSOA',
                                'last_name' => 'Laurent',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA FOI CHRETIENNE ET SON MYSTERE',
                            ],
                            [
                                'first_name' => 'ANDRIAMIARIMANANA',
                                'last_name' => 'Ainarinjato Jacky',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ETUDE SUR LA SIGNIFICATION BIBILIQUE DE L EXPIATION ET LA PROPITIATION',
                            ],
                            [
                                'first_name' => 'RANDRIAMAHOLIARIVELO',
                                'last_name' => 'Solofohery',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA GRACE ET SES IMPACTES SUR LE MONDE',
                            ],
                            [
                                'first_name' => 'RANDRIAMAMPIONONA',
                                'last_name' => 'Lova Hajaniaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'QUE VAIS JE VETIR ?',
                            ],
                            [
                                'first_name' => 'RANDRIAFANAMPY',
                                'last_name' => 'Aristide',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA CEREMONIE DE LA SAINTE CENE A TRAVERS LA BIBLE',
                            ],
                            [
                                'first_name' => 'RANAIVOHARIVONY',
                                'last_name' => 'Samoelina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'JESUS DUT-T-IL MOURIR SUR LA CROIX',
                            ],
                            [
                                'first_name' => 'TAFITARISON HERINASOAVINA',
                                'last_name' => 'Narindra',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LA COMPREHENSION DU MESSAGE DES TROIS ANGES DANS LE MONDE ADVENTISTE',
                            ],
                            [
                                'first_name' => 'RAZIRIMANANA',
                                'last_name' => 'Fredon',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES TROIS POINTS D APPUI POUR LE PASTEUR : LE MINISTERE PASTORAL, LE FOYER ET L EGLISE',
                            ],
                            [
                                'first_name' => 'RAVEARISON',
                                'last_name' => 'Nehemie Mamitiana',
                                'parcours' => 'Théologie',
                                'memory_title' => 'ESSAIE D INTERPRETATION THEOLOGIQUE DE JEREMIE 7:21-23 : LE SACRIFICE ET LA NOUVELLE ALLIANCE',
                            ],
                            [
                                'first_name' => 'RAVELONARIVO',
                                'last_name' => 'Fenosoa Harifenitra',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LES DIMENSIONS DE LA JUSTIFICATION',
                            ],
                            [
                                'first_name' => 'TOLOJANAHARY',
                                'last_name' => 'Andoniaina',
                                'parcours' => 'Théologie',
                                'memory_title' => 'LE MINISTERE PROPHETIQUE D ELLEN G. WHITE',
                            ],



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2008,
                'name' => 'ANT',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [

                              [
                                'first_name' => 'ARISON',
                                'last_name' => 'Lalaina',
                                'parcours' => 'BBA',
                                'memory_title' => 'SOCIETE ANONYME DES CIGARETTES MELIA DE MADAGASCAR',
                            ],
                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2007,
                'name' => 'AVANA',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2006,
                'name' => 'TOPAZE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2005,
                'name' => 'DOVE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2004,
                'name' => 'ZENITH',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2003,
                'name' => 'IOTA',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2002,
                'name' => 'FLEMBEAU',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2001,
                'name' => 'PHARE',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [





                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
            [
                'year' => 2000,
                'name' => 'ALETH',
                'stand_for' => ' ',
                'departments' => [

                    [
                        'name' => 'INFORMATIQUE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'GESTION',

                        'graduates' => [


                        ]
                    ],

                    [
                        'name' => 'THÉOLOGIE',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'SCIENCES INFIRMIÈRES',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉDUCATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'COMMUNICATION',

                        'graduates' => [



                        ]
                    ],

                    [
                        'name' => 'ÉTUDES ANGLOPHONES',

                        'graduates' => [



                        ]
                    ],

                ]
            ],
        ];

        return view('promotions.index', compact('promotions'));
    }


}
