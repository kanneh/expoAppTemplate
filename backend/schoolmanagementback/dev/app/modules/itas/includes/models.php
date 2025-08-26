<?php
use Kanneh\Datatable\Editor,
Kanneh\Datatable\Field,
Kanneh\Datatable\Upload,
Kanneh\Datatable\Options;

$mdRecPay = Editor::inst($coreconfig,"recpay","id")
->fields(
    Field::inst('id','id'),
    Field::inst('assnbr','assessmentnumber'),
    Field::inst('recnbr','receiptnumber'),
    Field::inst('sysfrom','paymentsystem'),
    Field::inst('assamount','amountpaid'),
    Field::inst('sysfrom','mop'),
    Field::inst('date(requesttime)','paymenttime')
);
$mdAsyAss = Editor::inst($coreconfig,"asycudaevents","id")
->fields(
    Field::inst('id','id'),
    Field::inst('evt_actor','requestby'),
    Field::inst('assnbr','assesmentnumber'),
    Field::inst('assser','assesmentserial'),
    Field::inst('assyr','assesmentyear'),
    Field::inst('assoffice','assesmentoffice'),
    Field::inst('regser','registrationserial'),
    Field::inst('regnbr','registrationnumber'),
    Field::inst('instanceid','instanceid'),
    Field::inst('curstatus','currentstatus'),
    Field::inst('date(requesttime)','requesttime'),
    Field::inst('response','response')
);