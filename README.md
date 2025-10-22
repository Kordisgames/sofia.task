## Запуск
> php artisan serve
> npm run dev

## Production
> npm run build
И отредактировать layout, чтобы подгружались скомпилированые стили








## Задача

Отправка/получение статусов лидов
Документация по настройке интеграции будет расположена на следующих страницах.

- Сделать мини-сайт на 2 страницы с примитивной навигацией для перехода по ним;
- На 1й странице расположить форму для отправки данных (с обязательными полями: firstName, lastName, phone, email);
- Реализовать отправку данных с помощью api-метода “addlead”. Поля box_id = 28, offer_id = 5, countryCode = GB, language = - en, password = qwerty12 - указать статично. ip - реальный ip пользователя, landingUrl - домен откуда был запрос;
- Все запросы нужно делать по адресу который указан в документации. Для запросов использовать - token:ba67df6a-a17c-476f-8e95-bcdb75ed3958
- На 2й странице расположить таблицу в которой будут отображаться статусы лидов (в формате: id, email, status, ftd). Так же - добавить фильтр для выборки лидов по дате;
- Реализовать получение статусов лидов с помощью api-метода “getstatuses” и наполнить таблицу;
- Залить проект на любой бесплатный хостинг и предоставить ссылку для просмотра;
- Залить проект на github/gitlab и предоставить ссылку на проект для просмотра.




Add lead


  cURL
   curl --location --request POST 'https://crm.belmar.pro/api/v1/addlead'
   --header 'token: <token>'
   --header 'Content-Type: application/json'
   --data-raw '{
       "firstName" : "",         // require
       "lastName" : "",          // require
       "phone" : "",             // require
       "email" : "",             // require
       "countryCode" : "",       // ISO 3166 Alpha-2 (example 'CA')
       "box_id" : "",            // require (get from the task)
       "offer_id" : "",          // require (get from the task)
       "landingUrl" : "",        // require
       "ip" : "",                // require
       "password" : "",
       "language" : "",
       "clickId" : "",
       "quizAnswers" : "",
       "custom1" : "",
       "custom2" : "",
       "custom3" : ""
   }'




Example response (JSON)
   Success:
   {
"status":true,
"id":"999",
"email":"test@gmail.com",
"autologin":"https://test-autologin.com"
   }


   Error:
   {"status":"false","error":"token does not exist"}
   {"status":"false","error":"box_id does not exist"}
   {"status":"false","error":"box_id not found"}
   {"status":"false","error":"offer_id does not exist"}
   {"status":"false","error":"offer_id not found"}
   {"status":"false","error":"countryCode does not exist"}
   {"status":"false","error":"phone does not exist"}
   {"status":"false","error":"firstName does not exist"}
   {"status":"false","error":"the lead is blacklisted"}
   {"status":"false","error":"Failed to register a lead"}
   {"status":"false","error":"invalid data"}




Get statuses
  cURL
   curl --location --request POST 'https://crm.belmar.pro/api/v1/getstatuses'
   --header 'token: <token>'
   --header 'Content-Type: application/json'
   --data-raw '{
       "date_from" : "2022-12-01 00:00:00", // default -30days, max -60days
       "date_to" : "2022-12-31 23:59:59",   // default now
       "page" : 0,                          // default 0
       "limit" : 100                        // default 100, max 500
   }'




Example response (JSON)
   Success:
   {
       "status":true,
"limit":"100",
"page":"0",
"data": "[{
    "id":"1",
    "email":"test@gmail.com",
    "status":"new",
    "ftd":"0"
}]"
   }


   Error:
   {"status":"false","error":"invalid token"}
