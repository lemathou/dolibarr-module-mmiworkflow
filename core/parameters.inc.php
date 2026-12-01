<?php

// Onglets de la page de configuration (RM4003, moteur mmicommon RM4001). Chaque séparateur
// nomme son onglet ('tab') ; les paramètres qui le suivent en héritent. Un mmicommon sans
// gestion des onglets ignore ces clés et affiche la page à plat.
$arrayofparametertabs = array(
	'orders'=>array('label'=>'MMIWorkflowTabOrders'),
	'shipping'=>array('label'=>'MMIWorkflowTabShipping'),
);

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'Customer'=>array('type'=>'separator','enabled'=>1, 'tab'=>'orders'),
	'SFYCUSTOM_FIELD_CLIENT_PRO'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),

	'Order'=>array('type'=>'separator','enabled'=>1, 'tab'=>'orders'),
	'SFYCUSTOM_LOCK'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	'MMI_ORDER_1CLIC'=>array('type'=>'separator','enabled'=>1, 'tab'=>'orders'),
	'MMI_ORDER_1CLIC_INVOICE_SHIPPING'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_INVOICE_SHIPPING_AUTOCLOSE'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_INVOICE'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_INVOICE_DELAY'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_INVOICE_EMAIL_AUTO'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_INVOICE_EMAIL_AUTO_NOPRO'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_API_SHIPPING'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_1CLIC_SHIPPING'=>array('type'=>'yesno','enabled'=>1, 'default'=>0), // RM3039
	'MMI_INVOICE_EMAILSEND'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),

	'Shipping'=>array('type'=>'separator','enabled'=>1, 'tab'=>'shipping'),
	'SHIPPING_PDF_HIDE_WEIGHT_AND_VOLUME'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'SHIPPING_PDF_HIDE_BATCH'=>array('type'=>'yesno','enabled'=>1, 'default'=>0), // MMI Hack
	'SHIPPING_PDF_HIDE_DELIVERY_DATE'=>array('type'=>'yesno','enabled'=>1, 'default'=>0), // MMI Hack
	'SHIPPING_PDF_ANTIGASPI'=>array('type'=>'yesno','enabled'=>1, 'default'=>0), // MMI Hack
	'MAIN_GENERATE_SHIPMENT_WITH_PICTURE'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_SHIPPING_PDF_MESSAGE'=>array('type'=>'html','enabled'=>1),
	'MMI_SHIPPING_PDF_LABEL_BOLD'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),
	'MMI_ORDER_SET_EXPE_OK'=>array('type'=>'yesno','enabled'=>1, 'default'=>0),

	'MMI_DRAFTIFY'=>array('type'=>'separator','enabled'=>1, 'tab'=>'orders'),
	'MMI_ORDER_DRAFTIFY'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_INVOICE_DRAFTIFY'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_INVOICE_DRAFTIFY_TYPES'=>array('type'=>'string', 'enabled'=>1),

	'MMI_1CT'=>array('type'=>'separator', 'enabled'=>1, 'tab'=>'orders'),
	'MMI_1CT_FIX'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
	'MMI_1CT_DIFFLIMIT'=>array('type'=>'decimal', 'enabled'=>1, 'default'=>0.03),
	'MMI_VAT_TX_FIX'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	'MMI_MISC'=>array('type'=>'separator', 'enabled'=>1, 'tab'=>'orders'),
	'SFY_ALERT_ORDER_NOT_SHIPPED'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),

	'MMI_CORE_MOVEMENT_LIST_ENHANCE'=>array('type'=>'yesno', 'enabled'=>1, 'default'=>0),
);
