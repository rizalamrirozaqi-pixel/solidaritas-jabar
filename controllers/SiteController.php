<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\httpclient\Client;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */




    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionSearch()
    {
        return $this->render('search');
    }

    public function actionStatistikProvinsi()
    {
       $dummyCards = array_fill(0, 8, []);
        $tabsData = [
            [
                'id' => 1,
                'bannerText' => 'Berikut ini merupakan data penetapan Bantuan Provinsi Tahap I dan PKH, data bantuan lainnya sedang dalam proses pengolahan.',
                'bannerColor' => 'bg-green-600', 
                'cards' => $dummyCards
            ],
            [
                'id' => 2,
                'bannerText' => 'Berikut ini merupakan data penetapan Bantuan Provinsi Tahap II dan PKH, data bantuan lainnya sedang dalam proses pengolahan.',
                'bannerColor' => 'bg-green-600',
                'cards' => $dummyCards
            ],
            [
                'id' => 3,
                'bannerText' => 'Berikut ini merupakan data penetapan Bantuan Provinsi Tahap III dan PKH, data bantuan lainnya sedang dalam proses pengolahan.',
                'bannerColor' => 'bg-green-600',
                'cards' => $dummyCards
            ],
            [
                'id' => 4,
                'bannerText' => 'Berikut ini merupakan data penetapan Bantuan Provinsi Tahap IV dan PKH, data bantuan lainnya sedang dalam proses pengolahan.',
                'bannerColor' => 'bg-green-600',
                'cards' => $dummyCards
            ],
        ];
        return $this->render('statistik-provinsi', [
            'tabsData' => $tabsData,
        ]);    
    }

    public function actionStatistikKabkota()
    {
        $cities = [
            'KOTA BANDUNG', 'KOTA CIMAHI', 'KAB. BANDUNG', 'KAB. BANDUNG BARAT',
            'KAB. BOGOR', 'KOTA BOGOR', 'KOTA DEPOK', 'KAB. BEKASI', 'KOTA BEKASI',
            'KAB. KARAWANG', 'KAB. SUBANG', 'KAB. PURWAKARTA', 'KAB. SUKABUMI',
            'KOTA SUKABUMI', 'KAB. CIANJUR', 'KAB. GARUT', 'KAB. TASIKMALAYA',
            'KOTA TASIKMALAYA', 'KAB. CIAMIS', 'KOTA BANJAR', 'KAB. PANGANDARAN',
            'KAB. KUNINGAN', 'KAB. CIREBON', 'KOTA CIREBON', 'KAB. MAJALENGKA',
            'KAB. SUMEDANG', 'KAB. INDRAMAYU'
        ];

        $tabsData = [];

        // Generate data dummy untuk setiap tahap (1-4)
        foreach (range(1, 4) as $tahap) {
            $cityData = [];
            foreach ($cities as $cityName) {
                // Buat angka statistik acak untuk setiap kota
                $penerima = number_format(rand(5000, 25000));
                $tersalurkan = number_format(rand(4000, intval(str_replace(',', '', $penerima))));

                $cityData[] = [
                    'name' => $cityName,
                    'penerima' => $penerima,
                    'tersalurkan' => $tersalurkan,
                ];
            }
            $tabsData[$tahap] = ['cities' => $cityData];
        }

        return $this->render('statistik-kabkota', [
            'tabsData' => $tabsData,
        ]);
    }

    public function actionInformasiPenolakan()
    {
        return $this->render('informasi-penolakan');
    }

        public function actionAlurPemberian()
    {
        return $this->render('alur-pemberian');
    }

    


}