<?php
function setActive($routeName)
{
	return request()->routeIs($routeName)?'active':'';
}

function setRealizoAuditoria($rowCount)
{
	if($rowCount>0)
	{
		return 'list-group-item-success';
	}else{
		return 'list-group-item-warning';
	}
}

function setActivaHref($rowCount,$category,$audit)
{
	if($rowCount<=0){
		return route('projects5s.preguntasyRespuestas',
			[
			'category'=>$category,
			'audit'=>$audit
			]);
	}else{
		return route('projects5s.index',
			[
				'audit'=>$audit
			]);
	}
}