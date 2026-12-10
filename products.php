<?php
/**
 * sublayout products
 *
 * @package	VirtueMart
 * @author Max Milbers
 * @link http://www.virtuemart.net
 * @copyright Copyright (c) 2014 VirtueMart Team. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL2, see LICENSE.php
 * @version $Id: cart.php 7682 2014-02-26 17:07:20Z Milbo $
 */

defined('_JEXEC') or die('Restricted access');
$products_per_row = $viewData['products_per_row'];
$currency = $viewData['currency'];
$showRating = $viewData['showRating'];
$verticalseparator = " vertical-separator";
echo shopFunctionsF::renderVmSubLayout('askrecomjs');

$ItemidStr = '';
$Itemid = shopFunctionsF::getLastVisitedItemId();
if(!empty($Itemid)){
	$ItemidStr = '&Itemid='.$Itemid;
}

foreach ($viewData['products'] as $type => $products ) {

	$rowsHeight = shopFunctionsF::calculateProductRowsHeights($products,$currency,$products_per_row);

	if(!empty($type) and count($products)>0){
		$productTitle = vmText::_('COM_VIRTUEMART_'.strtoupper($type).'_PRODUCT'); ?>
<div class="<?php echo $type ?>-view">
  <h4 itemprop="name"><?php echo $productTitle ?></h4>
		<?php // Start the Output
    }

	// Calculating Products Per Row
	$cellwidth = ' width'.floor ( 100 / $products_per_row );

	$BrowseTotalProducts = count($products);

	$col = 1;
	$nb = 1;
	$row = 1;

	foreach ( $products as $product ) {

		// Show the horizontal seperator
		if ($col == 1 && $nb > $products_per_row) { ?>
	<div class="horizontal-separator"></div>
		<?php }

		// this is an indicator wether a row needs to be opened or not
		if ($col == 1) { ?>
	<div class="row productwrap">
		<?php }

		// Show the vertical seperator
		if ($nb == $products_per_row or $nb % $products_per_row == 0) {
			$show_vertical_separator = ' ';
		} else {
			$show_vertical_separator = $verticalseparator;
		}

    // Show Products ?>
	<div class="product col-sm-6 col-md-<?php echo round(12/$products_per_row) . $show_vertical_separator ?>" itemtype="http://schema.org/Product" itemprop="itemListElement" itemscope>
		<div class="spacer">
		  <!--всплывающее окно короткого описания<div class="vm-product-media-container" data-title="<?php //echo $product->product_s_desc ?>">-->
			<div class="spacer-img">
			<div class="avstat">
    <?php if($product->product_availability){
        $availPathImage = VmConfig::get('assets_general_path') . 'images/availability/' . $product->product_availability;
        $availAlt = ($product->product_availability == '24h.gif') ? 'В наличии' : 'Под заказ';
        echo file_exists(JPATH_BASE.DS.$availPathImage) ? JHTML::image(JURI::root().$availPathImage, $availAlt, array('class' => 'availability')) : JText::_($product->product_availability); 
    } 
    ?>
</div>
				<a title="<?php echo $product->product_name ?>" href="<?php echo $product->link.$ItemidStr; ?>" itemprop="name">
					<?php
					echo $product->images[0]->displayMediaThumb('class="browseProductImage"', false);
					?>
				</a>
				<meta itemprop="image" content="<?php echo JURI::base().$product->images[0]->file_url?>"/>		
			       </div><!-- закрывающий </div> всплывающее окно короткого описания<!--spacer-img-->
             
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'location')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'available')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'roots')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'period')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'height')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'old')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'flavour')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'circl')); ?></div>
			 <div class="customfields10"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'delivery')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'pickup')); ?></div>
			 <div class="customfields"><?php echo shopFunctionsF::renderVmSubLayout('customfields',array('product'=>$product,'position'=>'custom')); ?></div>
			<div class="spacer-inner">	
				<div class="vm-product-rating-container">
					<?php echo shopFunctionsF::renderVmSubLayout('rating',array('showRating'=>$showRating, 'product'=>$product));
					if ( VmConfig::get ('display_stock', 1)) { ?>
						<span class="vmicon vm2-<?php echo $product->stock->stock_level ?>" title="<?php echo $product->stock->stock_tip ?>"></span>
					<?php }
					//echo shopFunctionsF::renderVmSubLayout('stockhandle',array('product'=>$product));
					?>
				</div>

				<div class="vm-product-descr-container-<?php echo $rowsHeight[$row]['product_s_desc'] ?>">
					<h3 itemprop="name"><?php //echo JHtml::link ($product->link.$ItemidStr, $product->product_name); ?>
					<?php //echo JHtml::link ($product->link.$ItemidStr, $product->product_name,' itemprop="url"'); ?>
					<?php echo JHtml::link ($product->link.$ItemidStr, $product->product_name,' itemprop="url"'); ?>
					</h3>
					<?php if(!empty($rowsHeight[$row]['product_s_desc'])){ ?>
					<p class="product_s_desc" itemprop="description">
						<?php // Product Short Description
						if (!empty($product->product_s_desc)) {
							//echo shopFunctionsF::limitStringByWord ($product->product_s_desc, 60, ' ...') ?>
						<?php } ?>
					</p>
				<?php  } ?>
				</div>

				<?php //echo $rowsHeight[$row]['price'] ?>
				<div class="vm3pr-<?php echo $rowsHeight[$row]['price'] ?>"> <?php
					echo shopFunctionsF::renderVmSubLayout('prices',array('product'=>$product,'currency'=>$currency)); ?>
					<div class="clear"></div>
				</div>
				<?php //echo $rowsHeight[$row]['customs'] ?>
				<div class="vm3pr-<?php echo $rowsHeight[$row]['customfields'] ?>"> <?php
					//echo shopFunctionsF::renderVmSubLayout('addtocart',array('product'=>$product,'rowHeights'=>$rowsHeight[$row])); ?>
				</div>
	        
<div><?php/*раскоммент если нужны отзывы в категории товаров
$comments = JPATH_SITE . '/components/com_jcomments/jcomments.php';
if (file_exists($comments)) {
require_once($comments);
$options = array();
$options['object_id'] = $product->virtuemart_product_id;
$options['object_group'] = 'com_virtuemart';
$options['published'] = 1;
$count = JCommentsModel::getCommentsCount($options);
echo $count ? ('<div class="otziv"><a class="jcetooltip" href="'.$product->link.'#jc" title="Посмотреть или оставить отзыв">Отзывов: '. $count . '</a></div>') : '<div class="otziv"><a class="jcetooltip" href="'.$product->link.'#jc" title="Нет отзывов об этом товаре">Отзывов: 0</a></div>';
} */?></div>
				<div class="but-plus-but"><div class="vm-details-button">
					<?php // Product Details Button
					$link = empty($product->link)? $product->canonical:$product->link;
					echo JHtml::link($link.$ItemidStr,vmText::_ ( 'COM_VIRTUEMART_PRODUCT_DETAILS' ), array ('title' => $product->product_name, 'class' => 'product-details' ) );
					//echo JHtml::link ( JRoute::_ ( 'index.php?option=com_virtuemart&view=productdetails&virtuemart_product_id=' . $product->virtuemart_product_id . '&virtuemart_category_id=' . $product->virtuemart_category_id , FALSE), vmText::_ ( 'COM_VIRTUEMART_PRODUCT_DETAILS' ), array ('title' => $product->product_name, 'class' => 'product-details' ) );
					?><div class="vm-details-button-2">
					<?php // Product Details Button
					$link = empty($product->link)? $product->canonical:$product->link;
					//echo JHtml::link($link.$ItemidStr,vmText::_ ( 'COM_VIRTUEMART_PRODUCT_DETAILS2' ), array ('title' => $product->product_name, 'class' => 'product-details' ) );
					//echo JHtml::link ( JRoute::_ ( 'index.php?option=com_virtuemart&view=productdetails&virtuemart_product_id=' . $product->virtuemart_product_id . '&virtuemart_category_id=' . $product->virtuemart_category_id , FALSE), vmText::_ ( 'COM_VIRTUEMART_PRODUCT_DETAILS' ), array ('title' => $product->product_name, 'class' => 'product-details' ) );
					?>
					</div></div></div>
			</div> <!--spacer-inner-->
		</div> <!--spacer-->
	</div>

	<?php
    $nb ++;

      // Do we need to close the current row now?
      if ($col == $products_per_row || $nb>$BrowseTotalProducts) { ?>
    <div class="clear"></div>
  </div>
      <?php
      	$col = 1;
		$row++;
    } else {
      $col ++;
    }
  }

      if(!empty($type)and count($products)>0){
        // Do we need a final closing row tag?
        //if ($col != 1) {
      ?>
    <div class="clear"></div>
  </div>
    <?php
    // }
    }
  }
