(function($){
$(function(){
    // Show/hide jacket row based on binding
    function updateJacketRow() {
        if($('#bpm_binding').val() === 'hardcover') {
            $('.bpm-jacket-row').show();
        } else {
            $('.bpm-jacket-row').hide();
        }
    }
    $('#bpm_binding').on('change', updateJacketRow);
    updateJacketRow();

    // Calculate paper usage
    function calcPaperUsage() {
        var qty = parseInt($('#bpm_qty').val()||'0',10);
        var binding = $('#bpm_binding').val();
        var flap = $('#bpm_flap').val();
        var jacket = $('#bpm_jacket').val();
        var book_id = $('#bpm_book_id').val();
        var pages = 0;
        if(book_id) {
            pages = $('#bpm_book_id option:selected').data('pages')||0;
        }
        // Inner paper: 500 sheets = 1 rim
        var inner_rims = Math.ceil((qty * (pages/16))/500);
        // Cover paper logic
        var covers_per_sheet = 3;
        if(binding==='paperback') {
            covers_per_sheet = (flap==='yes') ? 2 : 3;
        } else {
            covers_per_sheet = (flap==='yes' || jacket==='yes') ? 2 : 3;
        }
        var cover_sheets = Math.ceil(qty / covers_per_sheet);
        $('#bpm_paper_usage').html(
            '<strong>Inner Paper:</strong> '+inner_rims+' rim(s) (500 sheets/rim)<br>'+
            '<strong>Cover Paper:</strong> '+cover_sheets+' sheet(s) ('+covers_per_sheet+' covers/sheet)'
        );
    }
    $('#bpm_qty,#bpm_binding,#bpm_flap,#bpm_jacket,#bpm_book_id').on('change keyup', calcPaperUsage);
    calcPaperUsage();

    // Stages repeater
    var stages = window.bpmPrintOrderMeta ? window.bpmPrintOrderMeta.stages||[] : [];
    var $stagesWrap = $('#bpm_stages_repeater');
    function renderStages() {
    $stagesWrap.empty();
    var stageNames = window.bpmPrintOrderMeta.stage_names || [];
    var vendors = window.bpmPrintOrderMeta.vendors || [];
    // Ensure stages array matches stageNames
    stages = stageNames.map(function(name, i) {
        var existing = stages.find(function(s) { return s.name === name; });
        return existing || { name: name, amount: '', vendor: '', payment_status: 'paid' };
    });
    stages.forEach(function(stage, i) {
        // Filter vendors who provide this stage
        var stageName = stage.name;
        var filteredVendors = vendors.filter(function(v){
            return Array.isArray(v.stages) && v.stages.includes(stageName);
        });
        var vendorOptions = '';
        if(filteredVendors.length > 0) {
            vendorOptions = filteredVendors.map(function(v){
                return '<option value="'+v.id+'"'+(stage.vendor==v.id?' selected':'')+'>'+v.name+'</option>';
            }).join('');
        } else {
            vendorOptions = '<option value="">No vendor for this stage</option>';
        }
        $stagesWrap.append('<div class="bpm-stage-row" data-i="'+i+'">'+
            '<input type="text" name="bpm_stages['+i+'][name]" value="'+stage.name+'" readonly style="width:120px;background:#f7f7f7;" /> '+
            '<input type="number" name="bpm_stages['+i+'][amount]" value="'+(stage.amount||'')+'" placeholder="Amount" style="width:80px;" /> '+
            '<select name="bpm_stages['+i+'][vendor]" required '+(filteredVendors.length===0?'disabled':'')+'>'+vendorOptions+'</select> '+
            '<select name="bpm_stages['+i+'][payment_status]">'+
                '<option value="paid"'+((stage.payment_status==='paid')?' selected':'')+'>Paid</option>'+ 
                '<option value="due"'+((stage.payment_status==='due')?' selected':'')+'>Due</option>'+ 
            '</select> '+
        '</div>');
    });
    // No add/remove buttons
}
    $stagesWrap.on('click','#bpm-add-stage',function(){
        stages.push({name:'',amount:'',vendor:'',payment_status:'paid'});
        renderStages();
    });
    $stagesWrap.on('click','.bpm-remove-stage',function(){
        var i = $(this).closest('.bpm-stage-row').data('i');
        stages.splice(i,1);
        renderStages();
    });
    renderStages();

    // Other costs repeater
    var other_costs = window.bpmPrintOrderMeta ? window.bpmPrintOrderMeta.other_costs||[] : [];
    var $otherCostsWrap = $('#bpm_other_costs_repeater');
    function renderOtherCosts() {
        $otherCostsWrap.empty();
        other_costs.forEach(function(cost,i){
            $otherCostsWrap.append('<div class="bpm-other-cost-row" data-i="'+i+'">'+
                '<input type="text" name="bpm_other_costs['+i+'][label]" value="'+(cost.label||'')+'" placeholder="Label" style="width:120px;" /> '+
                '<input type="number" name="bpm_other_costs['+i+'][amount]" value="'+(cost.amount||'')+'" placeholder="Amount" style="width:80px;" /> '+
                '<button type="button" class="bpm-remove-other-cost">Remove</button>'+
            '</div>');
        });
        $otherCostsWrap.append('<button type="button" id="bpm-add-other-cost">Add Cost</button>');
    }
    $otherCostsWrap.on('click','#bpm-add-other-cost',function(){
        other_costs.push({label:'',amount:''});
        renderOtherCosts();
    });
    $otherCostsWrap.on('click','.bpm-remove-other-cost',function(){
        var i = $(this).closest('.bpm-other-cost-row').data('i');
        other_costs.splice(i,1);
        renderOtherCosts();
    });
    renderOtherCosts();

    // Real-time calculation
    function calcTotals() {
        var qty = parseInt($('#bpm_qty').val()||'0',10);
        var total = 0;
        stages.forEach(function(stage){
            total += parseFloat(stage.amount||0);
        });
        other_costs.forEach(function(cost){
            total += parseFloat(cost.amount||0);
        });
        $('#bpm_total_cost').val(total.toFixed(2));
        var cost_per_book = qty ? (total/qty) : 0;
        $('#bpm_cost_per_book').val(cost_per_book.toFixed(2));
    }
    $stagesWrap.on('change keyup','input,select',calcTotals);
    $otherCostsWrap.on('change keyup','input',calcTotals);
    $('#bpm_qty').on('change keyup',calcTotals);
    calcTotals();

    // Waste calculation
    $('#bpm_received_qty,#bpm_qty').on('change keyup',function(){
        var qty = parseInt($('#bpm_qty').val()||'0',10);
        var received = parseInt($('#bpm_received_qty').val()||'0',10);
        var waste = qty - received;
        $('#bpm_waste').val(waste>0?waste:0);
    });
});
})(jQuery);
