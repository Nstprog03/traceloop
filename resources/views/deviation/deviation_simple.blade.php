@if(isset($deviation) && !empty($deviation->error_code))
What is the error code associated with the deviation?
the error code is: {{$deviation->error_code}}.
@endif
@if(isset($deviation) && !empty($deviation->deviation_category))
Deviation category: {{$deviation->deviation_category}}.
@endif
@if(isset($deviation) && !empty($deviation->clia_task))
CLIA Impact: {{$deviation->clia_task}}.
@endif
@if(isset($deviation) && !empty($deviation->investigation_detail))
Investigation Detail: {{$deviation->investigation_detail}}.
@endif
@if((isset($deviation) && !empty($deviation->root_cause)))
Root cause: {{$deviation->root_cause}}.
    @if(isset($deviation) && !empty($deviation->other_explaination_details))
        Other Explanation:
        Explanation: {{ isset($deviation) ? $deviation->other_explaination_details : 'Not provided' }}.
    @endif
@endif
@if(isset($deviation) && !empty($deviation->final_product_status))
What is the final product status?

{{$deviation->final_product_status}}.
@endif
@if(isset($deviation) && !empty($deviation->donor_status))
What is the donor status?
{{$deviation->donor_status}}.

@endif
@if(isset($deviation) && !empty($deviation->equipment_status))
What is the status of the equipment?
{{$deviation->equipment_status}}.

@endif
@if(isset($deviation) && !empty($deviation->capa_requirement))
CAPA Requirement:
Does this deviation require a CAPA (Corrective and Preventive Action)?
{{$deviation->capa_requirement}}.

@endif
@if(isset($deviation) && !empty($deviation->signoff))
What is the current signoff status?:
{{ $deviation->signoff}}.

@endif
@if(isset($deviation) && !EMPTY($deviation->employe_error))
Did the error occur due to an employee error?
{{$deviation->employe_error}}.

@endif
@if(isset($deviation) && !empty($deviation->product_discrepancy)):
Did the error occur due to a product discrepancy?
{{$deviation->product_discrepancy}}.

@endif
@if(isset($deviation) && !empty($deviation->equipment_discrepancy))
Did the error occur due to an equipment discrepancy?
{{$deviation->equipment_discrepancy}}.

@endif
@if(isset($deviation) && !empty($deviation->procedural_discrepancy))
Procedural Discrepancy: {{ $deviation->procedural_discrepancy}}.

@endif
@if(isset($deviation) && !empty($deviation->other_investigation_detail))
Other Investigation Details: {{$deviation->other_investigation_detail}}.
@endif

@if(isset($deviation) && !empty($deviation->capa_prompt_testing))
{{$deviation->capa_prompt_testing}}
@endif