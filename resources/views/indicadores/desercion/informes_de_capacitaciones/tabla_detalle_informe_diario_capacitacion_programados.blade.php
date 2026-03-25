<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
    <tr class="success">
      <th class="align-right">Inicio Dia 1</th>
        <th class="align-right">0</th>
        <th class="align-right">1</th>
        <th class="align-right">2</th>
        <th class="align-right">3</th>
        <th class="align-right">4</th>
        <th class="align-right">5</th>
        <th class="align-right">6</th>
        <th class="align-right">7</th>
        <th class="align-right">8</th>
        <th class="align-right">9</th>
        <th class="align-right">10</th>
        <th class="align-right">11</th>
        <th class="align-right">12</th>
        <th class="align-right">13</th>
        <th class="align-right">14</th>
        <th class="align-right">15</th>
        <th class="align-right">16</th>
        <th class="align-right">17</th>
        <th class="align-right">18</th>
        <th class="align-right">19</th>
        <th class="align-right">20</th>
        <th class="align-right">21</th>
        <th class="align-right">22</th>
        <th class="align-right">23</th>
        <th class="align-right">24</th>
        <th class="align-right">25</th>
        <th class="align-right">26</th>
        <th class="align-right">27</th>
        <th class="align-right">28</th>
        <th class="align-right">29</th>
        <th class="align-right">Total</th>
    </tr>
    </thead>
    <tbody>
    <tr ng-repeat="day in resumen.diasProgramados">
        <td class="align-right">@{{day.inicio}}</td>
        <td class="align-right">@{{day.dia_0}}</td>
        <td class="align-right">@{{day.dia_1}}</td>
        <td class="align-right">@{{day.dia_2}}</td>
        <td class="align-right">@{{day.dia_3}}</td>
        <td class="align-right">@{{day.dia_4}}</td>
        <td class="align-right">@{{day.dia_5}}</td>
        <td class="align-right">@{{day.dia_6}}</td>
        <td class="align-right">@{{day.dia_7}}</td>
        <td class="align-right">@{{day.dia_8}}</td>
        <td class="align-right">@{{day.dia_9}}</td>
        <td class="align-right">@{{day.dia_10}}</td>
        <td class="align-right">@{{day.dia_11}}</td>
        <td class="align-right">@{{day.dia_12}}</td>
        <td class="align-right">@{{day.dia_13}}</td>
        <td class="align-right">@{{day.dia_14}}</td>
        <td class="align-right">@{{day.dia_15}}</td>
        <td class="align-right">@{{day.dia_16}}</td>
        <td class="align-right">@{{day.dia_17}}</td>
        <td class="align-right">@{{day.dia_18}}</td>
        <td class="align-right">@{{day.dia_19}}</td>
        <td class="align-right">@{{day.dia_20}}</td>
        <td class="align-right">@{{day.dia_21}}</td>
        <td class="align-right">@{{day.dia_22}}</td>
        <td class="align-right">@{{day.dia_23}}</td>
        <td class="align-right">@{{day.dia_24}}</td>
        <td class="align-right">@{{day.dia_25}}</td>
        <td class="align-right">@{{day.dia_26}}</td>
        <td class="align-right">@{{day.dia_27}}</td>
        <td class="align-right">@{{day.dia_28}}</td>
        <td class="align-right">@{{day.dia_29}}</td>
        <td class="align-right">@{{day.total}}</td>
    </tr>
    </tbody>
  </table>
</div>