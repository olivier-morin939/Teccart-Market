<td>{{ $row->articleName }}</td>
<td>{{ $row->offerer?->fname . ' ' . $row->offerer?->lname }}</td>
<td>{{ $row->receiver?->fname . ' ' . $row->receiver?->lname }}</td>
<td>{{ number_format($row->offeredPrice, 2, ',', ' ') . ' $' }}</td>
