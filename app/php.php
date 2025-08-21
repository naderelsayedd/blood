<?php
/**
 * Powered by SSC 1.0
 */

include('core.php');
define('NAVBAR_ACTIVE','matches');

if(!$users->has_permission('matches')){
    $SSC->msg($lang['no_permissions'],'index.php');
    exit;
}


switch ($_GET['do']){

    default:
        $hook_sql = " WHERE 1=1 ";

        $parpage = 5 ;
        $filter_name    = '' ;

        if($_POST['action'] == 'search'){
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            $search = dataforsql(trim($_POST['search']),true);

            if(mb_strlen(trim($search)) >= 7 and is_numeric(trim($search))){
                if(mb_substr($search,0,1) == '0'){
                    $search = mb_substr($search,1) ;
                }
            }

            $parpage = 500 ;
            $hook_sql .= " AND (A.match_team_1_name LIKE '%$search%' OR A.match_team_2_name LIKE '%$search%'  ) " ;
            $is_mode_search = true ;
        }

        $page = intval( $_GET['page'] ) ;
        $pages = new pages( "A.match_id", PREFIX_DB . "matches A " . $hook_sql, $parpage ) ;
        $page = ( $page < 1 or $page > $pages->nbpages ) ? 1:$page ;
        $navpages = $pages->make('matches.php*?page=*', $page ) ;
        $_page = ( ( int )$page - 1 ) * $parpage ;
        $sql_limit = " LIMIT $_page,$parpage " ;
        $sql_order = " ORDER BY A.match_id DESC " ;

        $sql = $SSC->query( "SELECT A.*
			FROM " . PREFIX_DB . "matches A
			$hook_sql $sql_order $sql_limit ;" );
        $matches_list = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $matches_list [] = $data ;
        }

        include $SSC->tpl('matches') ;
        break;

    case 'addmatch':
        $is_editmatch = false ;
        $matchdata = array();

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            if(intval($_POST['match_team_1_id']) < 1 or !team_exists($_POST['match_team_1_id'])){
                $SSC->msg($lang['match_team_1_wrong']);
            }

            if(intval($_POST['match_team_2_id']) < 1 or !team_exists($_POST['match_team_2_id'])){
                $SSC->msg($lang['match_team_2_wrong']);
            }

            if(intval($_POST['match_team_1_id']) == intval($_POST['match_team_2_id'])){
                $SSC->msg($lang['match_teams_wrong']);
            }

            if(intval($_POST['league_id']) < 1 or !league_exists($_POST['league_id'])){
                $SSC->msg($lang['league_select']);
            }

            if(intval($_POST['stadium_id']) < 1 or !stadium_exists($_POST['stadium_id'])){
                $SSC->msg($lang['stadium_select']);
            }

            $match_time = fetch_time($_POST['match_time']);
            if($match_time < (time()-(3600*24*366))){
                $SSC->msg($lang['match_date_wrong']);
            }

            $team_1_data = get_teamdata($_POST['match_team_1_id']);
            $team_2_data = get_teamdata($_POST['match_team_2_id']);
            $league_data = get_leaguedata($_POST['league_id']);
            $stadium_data = get_stadiumdata($_POST['stadium_id']);
            $stadium_data['stadium_seats_count'] = $SSC->query_stats('SUM(stadium_seats_count)',array('stadium_id'=>intval($stadium_data['stadium_id'])),'stadiumseats');
            if(!$stadium_data['stadium_seats_count']){
                $SSC->msg($lang['stadium_no_seats']);
            }


            $data   = array();
            $data['match_team_1_id']    = intval($team_1_data['team_id']) ;
            $data['match_team_1_name']  = dataforsql(trim($team_1_data['team_name']),true) ;
            $data['match_team_1_logo']  = dataforsql(trim($team_1_data['team_logo']),true) ;
            $data['match_team_2_id']    = intval($team_2_data['team_id']) ;
            $data['match_team_2_name']  = dataforsql(trim($team_2_data['team_name']),true) ;
            $data['match_team_2_logo']  = dataforsql(trim($team_2_data['team_logo']),true) ;
            $data['league_id']          = intval($league_data['league_id']) ;
            $data['league_name']        = dataforsql(trim($league_data['league_name']),true) ;
            $data['league_logo']        = dataforsql(trim($league_data['league_logo']),true) ;
            $data['stadium_id']         = intval($stadium_data['stadium_id']) ;
            $data['stadium_name']       = dataforsql(trim($stadium_data['stadium_name']),true) ;
            $data['stadium_image']      = dataforsql(trim($stadium_data['stadium_image']),true) ;
            $data['match_time']         = intval($match_time) ;
            $data['match_hijri_time']   = intval(hijri_to_time_from_post()) ;
            $data['match_hijri_date']   = dataforsql(hijri_to_time_from_post('-'),true) ;
            $data['match_notifications_active'] = intval($_POST['match_notifications_active']) ;



            $match_id = $SSC->insert($data,'matches');


            $stadium_data['seats_groups'] = get_stadium_seats_groups($stadium_data['stadium_id']);
            $seats_group_key = 1 ;
            foreach((array)$stadium_data['seats_groups'] as $seats_group_id => $seats_group_data){
                $SSC->insert(array('match_id'=>$match_id,
                    'match_seats_groupid' => $seats_group_key,
                    'match_seats_group'   => $seats_group_data['name'],
                    'match_seats_count'   => $seats_group_data['count'],
                    'match_tickets_count' => $seats_group_data['count']
                ),'matchseats');
                $seats_group_key++;
            }



            $SSC->log('match','add',$match_id,$userinfo['userid']);
            $SSC->msg($lang['match_add_successfully'],'matches.php?do=editseats&id='.$match_id);
            exit;
        }

        include $SSC->tpl('matches_add') ;
        break;

    case 'addeshtrak':
        $is_editmatch = false ;
        $matchdata = array();

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            if(intval($_POST['match_team_1_id']) < 1 or !team_exists($_POST['match_team_1_id'])){
                $SSC->msg($lang['match_team_1_wrong']);
            }

            if(!$_POST['match_team_2_id']=='eshtrak'){
                $SSC->msg('هناك مشكلة تقنية');
            }

            if(intval($_POST['match_team_1_id']) == intval($_POST['match_team_2_id'])){
                $SSC->msg($lang['match_teams_wrong']);
            }

            if(intval($_POST['league_id']) < 1 or !league_exists($_POST['league_id'])){
                $SSC->msg($lang['league_select']);
            }

            if(intval($_POST['stadium_id']) < 1 or !stadium_exists($_POST['stadium_id'])){
                $SSC->msg($lang['stadium_select']);
            }

            $match_time = fetch_time($_POST['match_time']);
            if($match_time < (time()-(3600*24*366))){
                $SSC->msg($lang['match_date_wrong']);
            }

            $team_1_data = get_teamdata($_POST['match_team_1_id']);
            $team_2_data = get_teamdata($_POST['match_team_2_id']);
            $league_data = get_leaguedata($_POST['league_id']);
            $stadium_data = get_stadiumdata($_POST['stadium_id']);
            $stadium_data['stadium_seats_count'] = $SSC->query_stats('SUM(stadium_seats_count)',array('stadium_id'=>intval($stadium_data['stadium_id'])),'stadiumseats');
            if(!$stadium_data['stadium_seats_count']){
                $SSC->msg($lang['stadium_no_seats']);
            }


            $data   = array();
            $data['match_team_1_id']    = intval($team_1_data['team_id']) ;
            $data['match_team_1_name']  = dataforsql(trim($team_1_data['team_name']),true) ;
            $data['match_team_1_logo']  = dataforsql(trim($team_1_data['team_logo']),true) ;
            $data['match_team_2_id']    = intval($team_2_data['team_id']) ;
            $data['match_team_2_name']  = dataforsql(trim($team_2_data['team_name']),true) ;
            $data['match_team_2_logo']  = dataforsql(trim($team_2_data['team_logo']),true) ;
            $data['league_id']          = intval($league_data['league_id']) ;
            $data['league_name']        = dataforsql(trim($league_data['league_name']),true) ;
            $data['league_logo']        = dataforsql(trim($league_data['league_logo']),true) ;
            $data['stadium_id']         = intval($stadium_data['stadium_id']) ;
            $data['stadium_name']       = dataforsql(trim($stadium_data['stadium_name']),true) ;
            $data['stadium_image']      = dataforsql(trim($stadium_data['stadium_image']),true) ;
            $data['match_time']         = intval($match_time) ;
            $data['match_hijri_time']   = intval(hijri_to_time_from_post()) ;
            $data['match_hijri_date']   = dataforsql(hijri_to_time_from_post('-'),true) ;
            $data['match_notifications_active'] = intval($_POST['match_notifications_active']) ;



            $match_id = $SSC->insert($data,'matches');


            $stadium_data['seats_groups'] = get_stadium_seats_groups($stadium_data['stadium_id']);
            $seats_group_key = 1 ;
            foreach((array)$stadium_data['seats_groups'] as $seats_group_id => $seats_group_data){
                $SSC->insert(array('match_id'=>$match_id,
                    'match_seats_groupid' => $seats_group_key,
                    'match_seats_group'   => $seats_group_data['name'],
                    'match_seats_count'   => $seats_group_data['count'],
                    'match_tickets_count' => $seats_group_data['count']
                ),'matchseats');
                $seats_group_key++;
            }



            $SSC->log('match','add',$match_id,$userinfo['userid']);
            $SSC->msg($lang['match_add_successfully'],'matches.php?do=editseats&id='.$match_id);
            exit;
        }

        include $SSC->tpl('eshtrak_add') ;
        break;


    case 'editmatch':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }


        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }


            $match_time = fetch_time($_POST['match_time']);
            if($match_time < (time()-(3600*24*366))){
                $SSC->msg($lang['match_date_wrong']);
            }

            $data   = array();
            $data['match_time']         = intval($match_time) ;
            $data['match_hijri_time']   = intval(hijri_to_time_from_post()) ;
            $data['match_hijri_date']   = dataforsql(hijri_to_time_from_post('-'),true) ;
            $data['match_active']       = intval($_POST['match_active']) ;
            $data['match_notes']        = dataforsql(trim($_POST['match_notes']),true) ;
            $data['match_notifications_active'] = intval($_POST['match_notifications_active']) ;



            $SSC->update($data,$matchdata['match_id'],'matches','match_id');
            $SSC->log('match','edit',$matchdata['match_id'],$userinfo['userid']);
            $SSC->msg($lang['match_edit_successfully'],'matches.php');
            exit;
        }

        include $SSC->tpl('matches_add') ;
        break;

    case 'delmatch':
        if(!$SSC->is_valid_token()){
            $SSC->msg($lang['error'],'index.php');
        }

        if(!in_array($userinfo['userid'],array(1))){
            $SSC->msg('لايمكنك الحذف راجع إدارة نظم المعلومات !','matches.php');
            exit;
        }

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }


        $SSC->delete(array('match_id'=>$matchdata['match_id']),'matches');
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchgates',null);
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchstatements',null);
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchseats',null);
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchgifts',null);
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'invoices',null);
        $SSC->delete(array('match_id'=>$matchdata['match_id']),'tickets',null);
        $SSC->log('match','delete',$matchdata['match_id'],$userinfo['userid']);
        $SSC->go_to('matches.php');
        break;

    case 'stats':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        $matchdata['seats_groups'] = get_match_seats_groups($matchdata['match_id']);
        $matchdata['match_seats_count'] = $SSC->query_stats('SUM(match_seats_count)',array('match_id'=>intval($matchdata['match_id'])),'matchseats');
        $matchdata['match_tickets_count'] = $SSC->query_stats('SUM(match_tickets_count)',array('match_id'=>intval($matchdata['match_id'])),'matchseats');
        $matchdata['match_tickets_sold'] = $SSC->query_stats('count(ticket_id)',array('match_id'=>intval($matchdata['match_id'])),'tickets');
        $matchdata['match_tickets_available'] = $matchdata['match_tickets_count'] - $matchdata['match_tickets_sold'] ;
        $matchdata['match_tickets_sold_total'] = $SSC->query_stats('SUM(ticket_price)',array('match_id'=>intval($matchdata['match_id'])),'tickets');
        $matchdata['match_tickets_used'] = $SSC->query_stats('count(ticket_id)',array('match_id'=>intval($matchdata['match_id']),'ticket_used'=>1),'tickets');
        $matchdata['match_tickets_unused'] = $matchdata['match_tickets_sold']-$matchdata['match_tickets_used'] ;


        $sql = $SSC->query("SELECT match_seats_groupid, SUM(ticket_price) as ticket_price_total
			FROM " . PREFIX_DB . "tickets
			where match_id=".intval($matchdata['match_id'])."
			Group By match_seats_groupid");

        while ( $data = $SSC->fetch( $sql ) ) {
            $matchdata['seats_groups'][$data['match_seats_groupid']]['ticket_price_total'] = floatval($data['ticket_price_total']) ;
        }

        $sql = $SSC->query("SELECT match_seats_groupid, count(ticket_id) as tickets_used
			FROM " . PREFIX_DB . "tickets
			where match_id=".intval($matchdata['match_id'])." AND ticket_used=1
			Group By match_seats_groupid");

        while ( $data = $SSC->fetch( $sql ) ) {
            $matchdata['seats_groups'][$data['match_seats_groupid']]['tickets_used'] = intval($data['tickets_used']) ;
            $matchdata['seats_groups'][$data['match_seats_groupid']]['tickets_unused'] =$matchdata['seats_groups'][$data['match_seats_groupid']]['tickets_sold'] - intval($data['tickets_used']) ;
        }

        $sql = $SSC->query("SELECT ticket_used_gateid, ticket_used_gatename, ticket_used_gatecontroller , count(ticket_id) as tickets_used
			FROM " . PREFIX_DB . "tickets
			WHERE match_id=".intval($matchdata['match_id'])." AND ticket_used=1
			GROUP BY ticket_used_gateid
			ORDER BY tickets_used DESC");
        $top_gates = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $top_gates[$data['ticket_used_gateid']] = $data ;
        }



        $sql = $SSC->query( "SELECT A.*
			FROM " . PREFIX_DB . "partners A
			WHERE match_id=".intval($matchdata['match_id'])."
			ORDER BY A.partner_id DESC ;" );
        $partners_list = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $data['partner_tickets_stats_cost'] = $SSC->query_stats('sum(ticket_price)',array('match_id'=>intval($matchdata['match_id']),'partner_id'=>intval($data['partner_id'])),'tickets');
            $partners_list [] = $data ;
        }

        include $SSC->tpl('matches_stats') ;
        break;

    case 'statements':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchstatements',null);
            foreach((array)$_POST['statement_incomes_items'] as $statement_incomes_item_id => $statement_incomes_item_name){

                $statement_incomes_item_id    = (int)$statement_incomes_item_id ;
                $statement_incomes_item_name  = dataforsql(trim($statement_incomes_item_name),true) ;
                $statement_incomes_value      = floatval(abs($_POST['statement_incomes_values'][$statement_incomes_item_id])) ;

                if($statement_incomes_value > 0 and !empty($statement_incomes_item_name)){
                    $SSC->insert(array('match_id'=>$matchdata['match_id'],
                        'statement_item' => $statement_incomes_item_name,
                        'statement_value'   => $statement_incomes_value,
                        'statement_type'   =>'incomes'
                    ),'matchstatements');
                }

            }

            foreach((array)$_POST['statement_outlay_items'] as $statement_outlay_item_id => $statement_outlay_item_name){

                $statement_outlay_item_id    = (int)$statement_outlay_item_id ;
                $statement_outlay_item_name  = dataforsql(trim($statement_outlay_item_name),true) ;
                $statement_outlay_value      = floatval(abs($_POST['statement_outlay_values'][$statement_outlay_item_id])) ;

                if($statement_outlay_value > 0 and !empty($statement_outlay_item_name)){
                    $SSC->insert(array('match_id'=>$matchdata['match_id'],
                        'statement_item' => $statement_outlay_item_name,
                        'statement_value'   => $statement_outlay_value,
                        'statement_type'   =>'outlay'
                    ),'matchstatements');
                }

            }

            $SSC->msg($lang['changes_saved_successfully'],'matches.php?do=statements&id='.$matchdata['match_id']);
            exit;
        }

        $match_statements_incomes = $SSC->select(array('match_id'=>intval($matchdata['match_id']),'statement_type'=>'incomes'),'matchstatements',null,' ORDER BY statement_id ASC');
        for($i=0;$i<3;$i++){
            $match_statements_incomes [] = array();
        }

        $match_statements_outlay = $SSC->select(array('match_id'=>intval($matchdata['match_id']),'statement_type'=>'outlay'),'matchstatements',null,' ORDER BY statement_id ASC');
        for($i=0;$i<3;$i++){
            $match_statements_outlay [] = array();
        }



        $statements_incomes_total = $SSC->query_stats('SUM(statement_value)',array('match_id'=>intval($matchdata['match_id']),'statement_type'=>'incomes'),'matchstatements');
        $statements_outlay_total = $SSC->query_stats('SUM(statement_value)',array('match_id'=>intval($matchdata['match_id']),'statement_type'=>'outlay'),'matchstatements');
        $matchdata['match_tickets_sold_total'] = $SSC->query_stats('SUM(ticket_price)',array('match_id'=>intval($matchdata['match_id'])),'tickets');



        $sql = $SSC->query( "SELECT A.*
			FROM " . PREFIX_DB . "partners A
			WHERE match_id=".intval($matchdata['match_id'])."
			ORDER BY A.partner_id DESC ;" );
        $partners_list = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $data['partner_tickets_stats_cost'] = $SSC->query_stats('sum(ticket_price)',array('match_id'=>intval($matchdata['match_id']),'partner_id'=>intval($data['partner_id'])),'tickets');
            $partners_list [] = $data ;
        }


        include $SSC->tpl('matches_statements') ;
        break;

    case 'editseats':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        $matchdata['seats_groups'] = get_match_seats_groups($matchdata['match_id']);
        $matchdata['match_seats_count'] = $SSC->query_stats('SUM(match_seats_count)',array('match_id'=>intval($matchdata['match_id'])),'matchseats');
        $matchdata['match_tickets_count'] = $SSC->query_stats('SUM(match_tickets_count)',array('match_id'=>intval($matchdata['match_id'])),'matchseats');
        $matchdata['match_tickets_sold'] = $SSC->query_stats('count(ticket_id)',array('match_id'=>intval($matchdata['match_id'])),'tickets');
        $matchdata['match_tickets_available'] = $matchdata['match_tickets_count'] - $matchdata['match_tickets_sold'] ;

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            foreach((array)$matchdata['seats_groups']  as $seats_group_id => $seats_group_data){
                $price = floatval($_POST['seats_groups_prices'][$seats_group_id]);
                $parking = intval($_POST['seats_groups_parkings'][$seats_group_id]);
                $activ = intval($_POST['activ'][$seats_group_id]);
                $color = dataforsql(trim($_POST['seats_groups_colors'][$seats_group_id]),true);
                $SSC->update(array('match_ticket_price'=>$price,'match_ticket_parking'=>$parking,'activ'=>$activ,'match_ticket_color'=>$color),$matchdata['match_id'],'matchseats','match_id',' AND match_seats_groupid='.intval($seats_group_id).' ');
            }

            $data   = array();
            $data['match_active']       = intval($_POST['match_active']) ;
            $data['match_tickets_notes']        = dataforsql(trim($_POST['match_tickets_notes']),true) ;
            $SSC->update($data,$matchdata['match_id'],'matches','match_id');
            $SSC->log('match','edit',$matchdata['match_id'],$userinfo['userid']);

            $SSC->msg($lang['match_edit_successfully'],'matches.php');
            exit;
        }

        include $SSC->tpl('matches_seats') ;
        break;


    case 'previewtickets':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        $matchdata['seats_groups'] = get_match_seats_groups($matchdata['match_id']);

        include $SSC->tpl('matches_previewtickets') ;
        break;

    case 'previewticket':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }
        $matchdata['seats_groups'] = get_match_seats_groups($matchdata['match_id']);


        $ticketdata = $matchdata['seats_groups'][intval($_GET['gid'])];
        $ticketdata['match_seats_group'] = $ticketdata['seats_group_name'];
        $ticketdata['is_preview'] = true ;
        $ticketdata['ticket_id'] = '00000' ;

        fetch_ticket_pdf($matchdata,$ticketdata);
        exit;
        break;


    case 'gifts':
        $is_editmatch = true ;
        $show_gifts_prizedraw = false ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }

            if($matchdata['match_prizedraw']){
                $SSC->go_to('matches.php?do=gifts&id='.$matchdata['match_id']);
            }

            $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchgifts',null);
            $gift_item_sex1 = array();
            $gift_item_sex2 = array();
            foreach((array)$_POST['gift_items'] as $gift_item_id => $gift_item_name){

                $gift_item_id    = (int)$gift_item_id ;
                $gift_item_name  = dataforsql(trim($gift_item_name),true) ;
                $gift_item_sex1 = dataforsql(trim($_POST['sex1'][$gift_item_id])) ;
                $gift_item_sex2 = dataforsql(trim($_POST['sex2'][$gift_item_id])) ;

                if(!empty($gift_item_name)){
                    $SSC->insert(array('match_id'=>$matchdata['match_id'],
                        'gift_name' => $gift_item_name,
                        'sex1' => $gift_item_sex1,
                        'sex2' => $gift_item_sex2
                    ),'matchgifts');
                }
            }

            $SSC->msg($lang['changes_saved_successfully'],'matches.php?do=gifts&id='.$matchdata['match_id']);
            exit;
        }

        $sql = $SSC->query( "SELECT A.*,C.customer_name,C.customer_mobile
			FROM " . PREFIX_DB . "matchgifts A
			LEFT JOIN " . PREFIX_DB . "customers C on C.customer_id=A.customer_id
			WHERE A.match_id=".intval($matchdata['match_id'])."  ORDER BY A.gift_id ASC ;" );
        $match_gifts = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $match_gifts [] = $data ;
        }

        if(count($match_gifts)>0){
            $show_gifts_prizedraw = true ;
        }

        if(!$matchdata['match_prizedraw']){
            $match_gifts[]=array();
            $match_gifts[]=array();
            $match_gifts[]=array();
        }
        include $SSC->tpl('matches_gifts') ;
        break;

    case 'prizedraw':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if($matchdata['match_prizedraw']){
            $SSC->go_to('matches.php?do=gifts&id='.$matchdata['match_id']);
        }

        $match_gifts = $SSC->select(array('match_id'=>intval($matchdata['match_id'])),'matchgifts',null,' ORDER BY gift_id ASC');
        foreach($match_gifts as $gift) {
            $sql = $SSC->query("SELECT DISTINCT A.customer_id
			FROM " . PREFIX_DB . "tickets A
			WHERE A.match_id=" . intval($matchdata['match_id']) . " AND A.ticket_paid=1 AND A.ticket_used=1
			ORDER BY RAND()
			LIMIT " . count($match_gifts) . ";");

            $tickets_list = array();

            while ($data = $SSC->fetch($sql)) {
                if ($gift['sex1'] == 'ذكر' && $gift['sex2']!='أنثى') {
                    $data = $SSC->select(array('match_id' => intval($matchdata['match_id']), 'customer_id' => intval($data['customer_id']), 'sex' => 'ذكر'), 'tickets');
                } elseif ($gift['sex2'] == 'أنثى' && $gift['sex1']!='ذكر') {
                    $data = $SSC->select(array('match_id' => intval($matchdata['match_id']), 'customer_id' => intval($data['customer_id']), 'sex' => 'أنثى'), 'tickets');
                } else {
                    $data = $SSC->select(array('match_id' => intval($matchdata['match_id']), 'customer_id' => intval($data['customer_id'])), 'tickets');
                }
                if ($data['customer_id']) {
                    $tickets_list [$data['customer_id']] = $data;
                }
            }
            $t_id=0;
            $gt_data = array('customer_id'=>$tickets_list[$t_id]['customer_id'],
                'invoice_id'=>$tickets_list[$t_id]['invoice_id'],
                'ticket_id'=>$tickets_list[$t_id]['ticket_id']);
            $SSC->update($gt_data,$gift['gift_id'],'matchgifts','gift_id');
            $t_id++;
        }
        /*  if (count($match_gifts) != count($tickets_list)) {
              $SSC->msg($lang['match_gifts_no_customers']);
          }*/

        $t_id = 0 ;
        sort($tickets_list);


        if(count($match_gifts)<1){
            $SSC->msg($lang['match_no_gifts']);
        }



        $SSC->update(array('match_prizedraw'=>time(),'match_prizedraw_id'=>$userinfo['userid']),$matchdata['match_id'],'matches','match_id');
        $SSC->log('تم اختيار الفائزين للمباراة رقم ','edit',$matchdata['match_id'],$userinfo['userid']);

        $SSC->msg($lang['match_gifts_prizedraw_successfully'],'matches.php?do=gifts&id='.$matchdata['match_id']);
        break;

    case 'reprizedraw':
        $is_editmatch = true ;

        if($userinfo['userid']!=1){
            $SSC->msg($lang['no_permissions'],'index.php');
            exit;
        }

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if(!$matchdata['match_prizedraw']){
            $SSC->go_to('matches.php?do=gifts&id='.$matchdata['match_id']);
        }


        $SSC->update(array('match_prizedraw'=>0,'match_prizedraw_id'=>0),$matchdata['match_id'],'matches','match_id');
        $SSC->log(' تم إعادة ظبط الفائزون في المباراة ','edit',$matchdata['match_id'],$userinfo['userid']);

        $SSC->msg('تم إعادة ظبط الفائزون في المباراة بنجاح .','matches.php?do=gifts&id='.$matchdata['match_id']);
        break;

    case 'notifywinner':
        $is_editmatch = true ;

        $giftdata = $SSC->select(array('gift_id'=>intval($_GET['id'])),'matchgifts');
        if(!$giftdata['gift_id']){
            $SSC->go_to('matches.php');
        }

        $matchdata = $SSC->select(array('match_id'=>intval($giftdata['match_id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if(!$matchdata['match_prizedraw']){
            $SSC->go_to('matches.php?do=gifts&id='.$matchdata['match_id']);
        }

        $customerdata = $SSC->select(array('customer_id'=>intval($giftdata['customer_id'])),'customers');
        if(!$customerdata['customer_id']){
            $SSC->go_to('matches.php?do=gifts&id='.$matchdata['match_id']);
        }
        $m = $customerdata['customer_name'];
        $m .= '</br>';
        $m .= 'مبروك لقد فزت معنا بالتذكرة رقم : '.$giftdata['ticket_id'];
        $m .= '</br>';
        $m .= '</br>';
        $m .= 'بالهدية  : '.$giftdata['gift_name'];
        $ma = str_replace(' ', '%20', $m);
        //$xx = '966535523130';
        //	$SSC->sendSMS($customerdata['customer_mobile'],sprintf($lang['match_gifts_notifywinner_sms'],$giftdata['gift_name'],$giftdata['ticket_id']));
        //@get_content('http://gowhats.net/api/send_message?message='.$ma.'&phone='.$customerdata['customer_mobile'].'&user_name=qadsiah&password=E123654789');
        @gowhats(whatsapp_template($m),$customerdata['customer_mobile']);
        $SSC->log('تم تنبيه الفائز بالجائزة للمباراة  ','notes',$matchdata['match_id']);
        $SSC->msg($lang['match_gifts_notifywinner_successfully']);
        break;

    case 'gates':
        $is_editmatch = true ;

        $matchdata = $SSC->select(array('match_id'=>intval($_GET['id'])),'matches');
        if(!$matchdata['match_id']){
            $SSC->go_to('matches.php');
        }

        if($_POST['save'] == 'true'){
            @ set_time_limit(120);
            if(!$SSC->is_valid_token()){
                $SSC->msg($lang['error'],'index.php');
            }
            $SSC->delete(array('match_id'=>$matchdata['match_id']),'matchgates',null);
            foreach((array)$_POST['gates_items_name'] as $gate_item_id => $gate_item_name){

                $gate_item_id          = (int)$gate_item_id ;
                $gate_item_name        = dataforsql(trim($_POST['gates_items_name'][$gate_item_id]),true) ;
                $gate_item_password    = dataforsql(trim($_POST['gates_items_password'][$gate_item_id]),true) ;
                $gate_item_controller  = dataforsql(trim($_POST['gates_items_controller'][$gate_item_id]),true) ;
                $gateid                = intval($gates_items_gateid[$gate_item_id]) ? intval($gates_items_gateid[$gate_item_id]) : null ;

                if(!empty($gate_item_name) and !empty($gate_item_password) and !empty($gate_item_controller)){
                    $SSC->insert(array('gate_id'=>$gateid,
                        'match_id'=>$matchdata['match_id'],
                        'gate_name' => $gate_item_name,
                        'gate_password' => $gate_item_password,
                        'gate_controller' => $gate_item_controller
                    ),'matchgates');
                }
            }

            $SSC->msg($lang['changes_saved_successfully'],'matches.php?do=gates&id='.$matchdata['match_id']);
            exit;
        }

        $sql = $SSC->query( "SELECT A.*
			FROM " . PREFIX_DB . "matchgates A
			WHERE A.match_id=".intval($matchdata['match_id'])."
			ORDER BY A.gate_id ASC ;" );
        $match_gates = array();
        while ( $data = $SSC->fetch( $sql ) ) {
            $match_gates [] = $data ;
        }

        $match_gates[]=array();
        $match_gates[]=array();
        $match_gates[]=array();
        include $SSC->tpl('matches_gates') ;
        break;

}

?>
