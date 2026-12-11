<?php
/**
 *
 * Show the product details page
 *
 * @package	VirtueMart
 * @subpackage
 * @author Max Milbers, Eugen Stranz, Max Galt
 * @link http://www.virtuemart.net
 * @copyright Copyright (c) 2004 - 2014 VirtueMart Team. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 * VirtueMart is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 * @version $Id: default.php 8842 2015-05-04 20:34:47Z Milbo $
 */
// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die('Restricted access');
/**расскомметнить (удалить эту строку) или вкл ласт модиф
$time = $this->product->modified_on;
$date = new DateTime($time);
$LastModified_unix = $date->getTimestamp(); // время последнего изменения страницы
$LastModified = gmdate("D, d M Y H:i:s \G\M\T", $LastModified_unix);
$IfModifiedSince = false;
if (isset($_ENV['HTTP_IF_MODIFIED_SINCE']))
$IfModifiedSince = strtotime(substr($_ENV['HTTP_IF_MODIFIED_SINCE'], 5));
if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']))
$IfModifiedSince = strtotime(substr($_SERVER['HTTP_IF_MODIFIED_SINCE'], 5));
if ($IfModifiedSince && $IfModifiedSince >= $LastModified_unix) {
header($_SERVER['SERVER_PROTOCOL'] . ' 304 Not Modified');
exit;
}
header('Last-Modified: '. $LastModified);

   // $last_modified=strtotime($this->detail->modified);

   // JResponse::setHeader('Last-Modified',gmdate('D, d M Y H:i:s', $last_modified).' GMT');

   // if(isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE'])>=$last_modified){

    	//header($_SERVER['SERVER_PROTOCOL'].' 304 Not Modified');

    	//die;

    //	}

/* Let's see if we found the product */
if (empty($this->product)) {
	echo vmText::_('COM_VIRTUEMART_PRODUCT_NOT_FOUND');
	echo '<br /><br />  ' . $this->continue_link_html;
	return;
}

echo shopFunctionsF::renderVmSubLayout('askrecomjs',array('product'=>$this->product));



if(vRequest::getInt('print',false)){ ?>
<body onload="javascript:print();">
<?php } ?>
<!--Указывается схема Product.-->

<div class="productdetails-view productdetails">
	<?php
	// Выносим H1 и вступительный абзац на всю ширину над фото и таблицей
	$desc = explode('<hr id="system-readmore" />', $this->product->product_desc);
	if (!empty($desc[1])) { ?>
		<div class="product-description description_top">
			<?php echo $desc[0]; ?>
		</div>
	<?php } ?>

	<div class="vm-product-wrap row">
		<!-- Левая колонка: Фото -->
<div class="vm-product-media-img col-sm-5">
    <?php
    echo $this->loadTemplate('images');
    if (count($this->product->images) > 1) {
        echo $this->loadTemplate('images_additional');
    }
    ?>
    <?php
    // Модуль «Дисклеймер о фото» (кастомная позиция: photo_disclaimer)
    $photoDisclaimerModules = JModuleHelper::getModules('photo_disclaimer');
    if (!empty($photoDisclaimerModules)) {
        $attribs['style'] = 'none';
        foreach ($photoDisclaimerModules as $module) {
            echo JModuleHelper::renderModule($module, $attribs);
        }
    }
    ?>
</div>
		<!-- Правая колонка: Таблица ростовок и цен -->
		<div class="vm-product-details-inner col-sm-7">

	<?php echo shopFunctionsF::renderVmSubLayout('customfields', array('product'=>$this->product, 'position'=>'ontop')); ?>

	<?php // 1. Статус наличия и дата поступления (над таблицей) ?>
	<div class="product-stock-status">
		<?php if (!empty($this->product->product_availability)) { ?>
			<div class="avstat">
				<?php
				$availPathImage = VmConfig::get('assets_general_path') . 'images/availability/' . $this->product->product_availability;
				echo file_exists(JPATH_BASE . DS . $availPathImage)
					? JHTML::image(JURI::root() . $availPathImage, $this->product->product_availability, array('class' => 'availability'))
					: JText::_($this->product->product_availability);
				?>
			</div>
		<?php } ?>

		<?php
		$stockhandle = VmConfig::get('stockhandle', 'none');
		$product_available_date = substr($this->product->product_available_date, 0, 10);
		$current_date = date("Y-m-d");

		if ($product_available_date != '0000-00-00' && $current_date < $product_available_date) { ?>
			<div class="availability">
				<?php echo JText::_('COM_VIRTUEMART_PRODUCT_AVAILABLE_DATE') . ': ' . JHTML::_('date', $this->product->product_available_date, JText::_('DATE_FORMAT_LC')); ?>
			</div>
		<?php } elseif (($this->product->product_in_stock - $this->product->product_ordered) < 1 && $stockhandle == 'risetime' && VmConfig::get('rised_availability') && empty($this->product->product_availability)) { ?>
			<div class="availability">
				<?php
				$risedImg = VmConfig::get('assets_general_path') . 'images/availability/' . VmConfig::get('rised_availability');
				echo JText::_('COM_VIRTUEMART_PRODUCT_AVAILABILITY') . ': ';
				echo file_exists(JPATH_BASE . DS . $risedImg)
					? JHTML::image(JURI::root() . $risedImg, VmConfig::get('rised_availability'), array('class' => 'availability'))
					: JText::_(VmConfig::get('rised_availability'));
				?>
			</div>
		<?php } ?>
	</div>

	<?php // 2. Таблица ростовок и цен (catproduct) ?>
	<?php echo shopFunctionsF::renderVmSubLayout('customfields', array('product'=>$this->product, 'position'=>'normal')); ?>

	<?php // 3. Инфо-плашка о бесплатной доставке и заказе через Max ?>
	<div class="not_del">
		<?php
		jimport('joomla.application.module.helper');
		$modules = JModuleHelper::getModules('1-product-position');
		$attribs['style'] = 'xhtml';
		foreach ($modules as $module) {
			echo JModuleHelper::renderModule($module, $attribs);
		}
		?>
	</div>

	<?php // 4. Рейтинг и базовая цена «от» ?>
	<div class="vm-product-title">
		<div class="pull-left">
			<?php echo shopFunctionsF::renderVmSubLayout('rating', array('showRating'=>$this->showRating, 'product'=>$this->product)); ?>
		</div>
		<div class="pull-right">
			<div class="price-right">
				<?php echo shopFunctionsF::renderVmSubLayout('prices', array('product'=>$this->product, 'currency'=>$this->currency)); ?>
			</div>
		</div>
		<div class="clearfix"></div>
	</div>

	<?php
	if (!empty($this->product->event->afterDisplayTitle)) {
		echo is_array($this->product->event->afterDisplayTitle) ? implode('', $this->product->event->afterDisplayTitle) : $this->product->event->afterDisplayTitle;
	}
	?>

					
    		<?php if (!empty($this->product->product_s_desc)) { ?>
		     <div> <?php //echo JText::_('PRODUCT_SHORT_DESC');?> </div>
			  <div class="product-short-description ">
			    <?php
				    /** @todo Test if content plugins modify the product description */
				    //echo nl2br($this->product->product_s_desc);
				    ?>
		        </div>
			   <?php } // Product Short Description END ?>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'location')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'available')); ?></div>  
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'roots')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'period')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'height')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'old')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'flavour')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'circl')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'pickup')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'delivery')); ?></div>
			 <div class="customfields"><?php //echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'custom')); ?></div>
			
				<?php
				// TODO in Multi-Vendor not needed at the moment and just would lead to confusion
				/* $link = JRoute::_('index2.php?option=com_virtuemart&view=virtuemart&task=vendorinfo&virtuemart_vendor_id='.$this->product->virtuemart_vendor_id);
				  $text = vmText::_('COM_VIRTUEMART_VENDOR_FORM_INFO_LBL');
				  echo '<span class="bold">'. vmText::_('COM_VIRTUEMART_PRODUCT_DETAILS_VENDOR_LBL'). '</span>'; ?><a class="modal" href="<?php echo $link ?>"><?php echo $text ?></a><br />
				 */
				?>

				<div class="clear"></div>
				<?php
				//echo shopFunctionsF::renderVmSubLayout('addtocart',array('product'=>$this->product));
                echo shopFunctionsF::renderVmSubLayout('addtocart',array('product'=>$this->product,'position'=>'addcf'));
				//echo shopFunctionsF::renderVmSubLayout('stockhandle',array('product'=>$this->product));

				// Ask a question about this product
				if (VmConfig::get('ask_question', 0) == 1) {
					$askquestion_url = JRoute::_('index.php?option=com_virtuemart&view=productdetails&task=askquestion&virtuemart_product_id=' . $this->product->virtuemart_product_id . '&virtuemart_category_id=' . $this->product->virtuemart_category_id . '&tmpl=component', FALSE);
					?>
					<div class="ask-a-question">
						<a class="ask-a-question" href="<?php echo $askquestion_url ?>" rel="nofollow" ><?php echo vmText::_('COM_VIRTUEMART_PRODUCT_ENQUIRY_LBL') ?></a>
					</div>
				<?php
				}
				?>

				<?php
				// Manufacturer of the Product
				if (VmConfig::get('show_manufacturers', 1) && !empty($this->product->virtuemart_manufacturer_id)) {
				    echo $this->loadTemplate('manufacturer');
				}
				?>
		    </div>

		    <?php
		    // Product Navigation
		    if (VmConfig::get('product_navigation', 1)) {
			?>
		        <div class="product-neighbours">
				    <?php
				    if (!empty($this->product->neighbours ['previous'][0])) {
					$prev_link = JRoute::_('index.php?option=com_virtuemart&view=productdetails&virtuemart_product_id=' . $this->product->neighbours ['previous'][0] ['virtuemart_product_id'] . '&virtuemart_category_id=' . $this->product->virtuemart_category_id, FALSE);
					echo JHtml::_('link', $prev_link, $this->product->neighbours ['previous'][0]
						['product_name'], array('rel'=>'prev', 'class' => 'previous-page','data-dynamic-update' => '1'));
				    }
				    if (!empty($this->product->neighbours ['next'][0])) {
					$next_link = JRoute::_('index.php?option=com_virtuemart&view=productdetails&virtuemart_product_id=' . $this->product->neighbours ['next'][0] ['virtuemart_product_id'] . '&virtuemart_category_id=' . $this->product->virtuemart_category_id, FALSE);
					echo JHtml::_('link', $next_link, $this->product->neighbours ['next'][0] ['product_name'], array('rel'=>'next','class' => 'next-page','data-dynamic-update' => '1'));
				    }
				    ?>
			    	<div class="clear"></div>
		        </div>
			    <?php } // Product Navigation END
			    ?>

				

			    <?php
			    // Product Edit Link
			    echo $this->edit_link;
			    // Product Edit Link END
			    ?>

			    <?php
			    // PDF - Print - Email Icon
			    if (VmConfig::get('show_emailfriend') || VmConfig::get('show_printicon') || VmConfig::get('pdf_icon')) {
				?>
			        <div class="icons">
				    <?php

				    $link = 'index.php?tmpl=component&option=com_virtuemart&view=productdetails&virtuemart_product_id=' . $this->product->virtuemart_product_id;

					echo $this->linkIcon($link . '&format=pdf', 'COM_VIRTUEMART_PDF', 'pdf_button', 'pdf_icon', false);
				    //echo $this->linkIcon($link . '&print=1', 'COM_VIRTUEMART_PRINT', 'printButton', 'show_printicon');
					echo $this->linkIcon($link . '&print=1', 'COM_VIRTUEMART_PRINT', 'printButton', 'show_printicon',false,true,false,'class="printModal"');
					$MailLink = 'index.php?option=com_virtuemart&view=productdetails&task=recommend&virtuemart_product_id=' . $this->product->virtuemart_product_id . '&virtuemart_category_id=' . $this->product->virtuemart_category_id . '&tmpl=component';
				    echo $this->linkIcon($MailLink, 'COM_VIRTUEMART_EMAIL', 'emailButton', 'show_emailfriend', false,true,false,'class="recommened-to-friend"');
				    ?>
			    	<div class="clear"></div>
			        </div>
			    <?php } // PDF - Print - Email Icon END
			    ?>

		</div> <!--/.col-sm-7-->
		<div class="clear"></div>
    </div> <!--/.row-->

    <div class="row">
	    <div class="col-sm-12">
			<?php
			// event onContentBeforeDisplay
			echo $this->product->event->beforeDisplayContent; ?>

<div class="product-vertical-blocks">

	<?php // 1. Основное описание товара ?>
	<?php if (!empty($desc[1]) || !empty($this->product->product_desc)) { ?>
		<div class="product-section product-section-desc" id="desc">
			<?php if (!empty($desc[1])) { ?>
				<div class="product-description description_bottom"><?php echo $desc[1]; ?></div>
			<?php } else { ?>
				<div class="product-description"><?php echo $this->product->product_desc; ?></div>
			<?php } ?>
		</div>
	<?php } ?>

	<?php // 2. Модуль «Вопрос-ответ» (позиция: product-faq) ?>
	<?php
	jimport('joomla.application.module.helper');
	$faqModules = JModuleHelper::getModules('product-faq');
	if (!empty($faqModules)) {
		$attribs['style'] = 'xhtml';
		echo '<div class="product-section product-section-faq" id="faq">';
		foreach ($faqModules as $module) {
			echo JModuleHelper::renderModule($module, $attribs);
		}
		echo '</div>';
	}
	?>

<div class="relatedbox">
	<h2 class="relatedbox-title"><?php echo JText::_('VM_NG_RELATED_TREES_TITLE'); ?></h2>
	<?php
	echo shopFunctionsF::renderVmSubLayout('customfields', array('product'=>$this->product,'position'=>'related_products','class'=> 'product-related-products','customTitle' => false ));
	?>
</div>

	<?php // 3. Модуль «Доставка и оплата» (существующая позиция: deliver) ?>
	<?php
	$deliverModules = JModuleHelper::getModules('deliver');
	if (!empty($deliverModules)) {
		$attribs['style'] = 'header';
		echo '<div class="product-section product-section-deliver" id="deliver">';
		foreach ($deliverModules as $module) {
			echo JModuleHelper::renderModule($module, $attribs);
		}
		echo '</div>';
	}
	?>

	<?php // 4. Модуль «Отзывы» (позиция: product-reviews) ?>
	<?php
	$reviewModules = JModuleHelper::getModules('product-reviews');
	if (!empty($reviewModules)) {
		$attribs['style'] = 'xhtml';
		echo '<div class="product-section product-section-reviews" id="reviews">';
		foreach ($reviewModules as $module) {
			echo JModuleHelper::renderModule($module, $attribs);
		}
		echo '</div>';
	}
	?>

</div>

			
<?php
		    // Product Packaging
		    $product_packaging = '';
		    if ($this->product->product_box) {
			?>
		        <div class="product-box">
			    <?php
			        echo vmText::_('COM_VIRTUEMART_PRODUCT_UNITS_IN_BOX') .$this->product->product_box;
			    ?>
		        </div>
		    <?php } // Product Packaging END ?>

		    <?php 
			echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'onbot'));

		   // echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'related_products','class'=> 'product-related-products','customTitle' => true ));

			echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$this->product,'position'=>'related_categories','class'=> 'product-related-categories'));

			?>

			<?php // onContentAfterDisplay event
			echo $this->product->event->afterDisplayContent;

			// Show child categories
			if (VmConfig::get('showCategory', 1)) {
				//echo $this->loadTemplate('showcategory');
			} ?>

		</div> <!--/.col-sm-12-->
	</div> <!--/.row-->

		    <div class="spacer-buy-area">
<?php // Back To Category Button
				if ($this->product->virtuemart_category_id) {
					$catURL =  JRoute::_('index.php?option=com_virtuemart&view=category&virtuemart_category_id='.$this->product->virtuemart_category_id, FALSE);
					$categoryName = vmText::_($this->product->category_name) ;
				} else {
					$catURL =  JRoute::_('index.php?option=com_virtuemart');
					$categoryName = vmText::_('COM_VIRTUEMART_SHOP_HOME') ;
				}
				?>
				<div class="back-to-category">
			    	<a href="<?php echo $catURL ?>" class="abacktocat" title="<?php echo $categoryName ?>"><?php echo vmText::sprintf('COM_VIRTUEMART_CATEGORY_BACK_TO',$categoryName) ?></a>
				</div>
	<?php

	$j = 'jQuery(document).ready(function($) {
		Virtuemart.product(jQuery("form.product"));

		$("form.js-recalculate").each(function(){
			if ($(this).find(".product-fields").length && !$(this).find(".no-vm-bind").length) {
				var id= $(this).find(\'input[name="virtuemart_product_id[]"]\').val();
				Virtuemart.setproducttype($(this),id);

			}
		});
	});';
	//vmJsApi::addJScript('recalcReady',$j);

	/** GALT
		 * Notice for Template Developers!
		 * Templates must set a Virtuemart.container variable as it takes part in
		 * dynamic content update.
		 * This variable points to a topmost element that holds other content.
		 */
	$j = "Virtuemart.container = jQuery('.productdetails-view');
	Virtuemart.containerSelector = '.productdetails-view';";

	vmJsApi::addJScript('ajaxContent',$j);

	echo vmJsApi::writeJS();
	
	if ($this->product->prices['salesPrice'] > 0) {
	echo shopFunctionsF::renderVmSubLayout('snippets',array('product'=>$this->product, 'currency'=>$this->currency, 'showRating'=>$this->showRating));
}
	?> 
</div> <!--/.productdetails-->



