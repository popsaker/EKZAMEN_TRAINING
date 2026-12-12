<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public $password;
    public static function tableName()
    {
        return '{{%user}}'; // Обратные кавычки важны, так как 'user' - зарезервированное слово
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email'], 'required'],           
            [['password'], 'required', 'on' => 'insert'],            
            [['role_id', 'created_at', 'updated_at'], 'integer'],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['email', 'password_hash', 'access_token'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['auth_key'], 'string', 'max' => 32],
            [['password'], 'safe'],
            
            // Связь с ролью
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        if (!empty($this->password)) {
            $this->setPassword($this->password);
        } 
        elseif ($insert) {
            $this->addError('password', 'Пароль обязателен для нового пользователя.');
            return false;
        }
        return true;
    }
    return false;
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'phone' => 'Phone',
            'role_id' => 'Role',
            'auth_key' => 'Auth Key',
            'access_token' => 'Access Token',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Связь с таблицей ролей
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    /**
     * Связь с таблицей аренд
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['user_id' => 'id']);
    }

    // =================================================================
    // МЕТОДЫ ДЛЯ АВТОРИЗАЦИИ (IdentityInterface)
    // =================================================================

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Ищет пользователя по username (в нашем случае по email)
     * Этот метод вызывается из LoginForm
     */
    public static function findByUsername($username)
    {
        return static::findOne(['email' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Проверка пароля (использует хеш)
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Установка пароля (генерация хеша)
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Генерация AuthKey перед сохранением
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Генерация AccessToken
     */
    public function generateAccessToken()
    {
        $this->access_token = Yii::$app->security->generateRandomString();
    }

        /**
     * Проверка, является ли текущий пользователь администратором
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role_id == 1; // id роли администратора = 1
    }
}