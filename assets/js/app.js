function confirmDelete(){return confirm('Are you sure you want to delete this record?');}
function printTicket(){window.print();}
const bookingForm=document.getElementById('bookingForm');
if(bookingForm){
  const fare=parseFloat(bookingForm.dataset.fare || '0');
  const seats=document.getElementById('seatInput');
  const total=document.getElementById('bookingTotal');
  const updateTotal=()=>{ total.textContent='₹'+((parseInt(seats.value||'1',10)||1)*fare).toFixed(2); };
  seats.addEventListener('input',updateTotal);
  updateTotal();
}
