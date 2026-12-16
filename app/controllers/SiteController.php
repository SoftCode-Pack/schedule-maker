<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\site\LoginForm;
use app\models\site\RegisterForm;
use app\models\site\RequestPasswordResetForm;
use app\models\site\ResendVerificationEmailForm;
use app\models\site\ResetPasswordForm;
use app\models\site\VerifyEmailForm;
use InvalidArgumentException;
use Yii;
use yii\base\Exception;
use yii\base\Security;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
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
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionRegister() : Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $registerForm = new RegisterForm();
        if ($registerForm->load(Yii::$app->request->post()) && $registerForm->validate()) {
            if ($registerForm->register()) {
                if (!$registerForm->sendMail()) {
                    Yii::$app->session->setFlash('error',Yii::t('app','Email could not be sent. Please try again.'));

                    return $this->redirect(['resend-verification-email']);
                } else {
                    Yii::$app->session->setFlash('success',Yii::t('app','A confirmation link has been sent to your email address.'));

                    return $this->goHome();
                }
            } else {
                Yii::$app->session->setFlash('error',Yii::t('app','Internal server error.'));
            }
        }

        return $this->render('register', ['registerForm' => $registerForm]);
    }

    public function actionResendVerificationEmail(): string|Response
    {
        $model = new ResendVerificationEmailForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
            }
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmail(string $token): Response
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->verifyEmail()) {
            Yii::$app->session->setFlash('success', \Yii::t('app','Your email has been confirmed!'));
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', Yii::t('app','Email could not be sent. Please try again.'));
        return $this->goHome();
    }

    /**
     * @throws Exception
     */
    public function actionRequestPasswordReset(): string|Response
    {
        $model = new RequestPasswordResetForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $model->generatePasswordResetToken();

            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success',  Yii::t('app','Check your email for further instructions.'));

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', Yii::t('app','Email could not be sent. Please try again.'));
        }

        return $this->render('requestPasswordReset', [
            'model' => $model,
        ]);
    }

    /**
     * @throws BadRequestHttpException
     */
    public function actionResetPassword(string $token): string|Response
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (\yii\base\InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        $model->email = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }
}
