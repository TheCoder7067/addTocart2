<?php 
   $total = 0; 
   $count = 0;
   if (!empty($cart)){
       foreach ($cart as $it){ 
           $sub = $it['price'] * $it['qty'];
           $total += $sub; $count += $it['qty'];
         ?>
<tr>
   <td class='align-middle'><b><?= $it['name'] ?></b></td>
   <td class='text-center align-middle'>
      <div class='btn-group border rounded-pill'>
         <button type='button' onclick='cartAction(<?= $it['id'] ?>,"remove")' class='btn btn-sm btn-light'>
         <i class='fas fa-minus text-danger'></i>
         </button>
         <span class='btn btn-sm btn-light disabled'><?= $it['qty'] ?></span>
         <button type='button' onclick='cartAction(<?= $it['id'] ?>,"add","<?= $it['name'] ?>",<?= $it['price'] ?>)' class='btn btn-sm btn-light'>
         <i class='fas fa-plus text-success'></i>
         </button>
      </div>
   </td>
   <td class='text-right align-middle'>₹<?= number_format($sub) ?></td>
   <td class='text-center align-middle'>
      <a href='javascript:void(0)' onclick='cartAction(<?= $it['id'] ?>,"delete")' class='text-muted'>
      <i class='fas fa-trash'></i>
      </a>
   </td>
</tr>
<?php } ?>
<tr class='bg-light'>
   <td colspan='2'><b>Total</b></td>
   <td class='text-right text-primary'><b>₹<?= number_format($total) ?></b></td>
   <td></td>
</tr>
<input type="hidden" id="hidden-count" value="<?= $count ?>">
<?php }else{ ?>
<tr>
   <td colspan='4' class='text-center py-5 text-muted'>Your cart is empty</td>
</tr>
<input type="hidden" id="hidden-count" value="0">
<?php } ?>