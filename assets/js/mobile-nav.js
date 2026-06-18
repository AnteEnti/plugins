/**
 * AnteEnti Telugu Q&A UI - Frontend Text Cleanup
 *
 * Purpose:
 * - Convert remaining AnsPress frontend labels into Telugu
 * - Update search placeholders
 * - Avoid editing AnsPress core files
 */

(function () {
	'use strict';

	if (!window.AnteEntiQAUI || !window.AnteEntiQAUI.isQaArea) {
		return;
	}

	function replaceTextNodeText(root) {
		const replacements = {
			'Ask question': 'ప్రశ్న అడగండి',
			'Ask Question': 'ప్రశ్న అడగండి',
			'Search': 'వెతకండి',
			'Order By:': 'క్రమబద్ధీకరణ:',
			'Order By': 'క్రమబద్ధీకరణ',
			'Order by': 'క్రమబద్ధీకరణ',
			'Active': 'చురుకైనవి',
			'Newest': 'కొత్తవి',
			'Oldest': 'పాతవి',
			'Voted': 'ఎక్కువ ఓట్లు',
			'Answers': 'సమాధానాలు',
			'Unanswered': 'సమాధానం లేనివి',
			'Category': 'విభాగం',
			'Categories': 'విభాగాలు',
			'Tag': 'ట్యాగ్',
			'Tags': 'ట్యాగులు',
			'Clear Filter': 'ఫిల్టర్ తొలగించండి',
			'Clear filter': 'ఫిల్టర్ తొలగించండి',
			'There are no questions matching your query or you do not have permission to read them.': 'మీ వెతుకులాటకు సరిపడే ప్రశ్నలు లేవు లేదా ఈ ప్రశ్నలను చూడటానికి మీకు అనుమతి లేదు.'
		};

		const walker = document.createTreeWalker(
			root,
			NodeFilter.SHOW_TEXT,
			{
				acceptNode: function (node) {
					if (!node.nodeValue || !node.nodeValue.trim()) {
						return NodeFilter.FILTER_REJECT;
					}

					const parent = node.parentElement;

					if (!parent) {
						return NodeFilter.FILTER_REJECT;
					}

					if (
						parent.closest('script') ||
						parent.closest('style') ||
						parent.closest('textarea')
					) {
						return NodeFilter.FILTER_REJECT;
					}

					return NodeFilter.FILTER_ACCEPT;
				}
			}
		);

		let node;

		while ((node = walker.nextNode())) {
			let value = node.nodeValue;

			Object.keys(replacements).forEach(function (englishText) {
				if (value.trim() === englishText) {
					value = value.replace(englishText, replacements[englishText]);
				}
			});

			node.nodeValue = value;
		}
	}

	function updatePlaceholders() {
		const searchInputs = document.querySelectorAll(
			'#anspress input[type="search"], #anspress input[type="text"], .anteenti-home-search-input'
		);

		searchInputs.forEach(function (input) {
			const placeholder = input.getAttribute('placeholder');

			if (!placeholder) {
				return;
			}

			if (
				placeholder === 'Search questions...' ||
				placeholder === 'Search questions' ||
				placeholder.toLowerCase().includes('search')
			) {
				input.setAttribute('placeholder', 'ప్రశ్నలను వెతకండి...');
			}
		});
	}

	function updateButtons() {
		const buttons = document.querySelectorAll(
			'#anspress button, #anspress input[type="submit"], #anspress .ap-btn'
		);

		buttons.forEach(function (button) {
			if (button.tagName === 'INPUT') {
				if (button.value === 'Search') {
					button.value = 'వెతకండి';
				}

				if (button.value === 'Ask question' || button.value === 'Ask Question') {
					button.value = 'ప్రశ్న అడగండి';
				}
			} else {
				const text = button.textContent.trim();

				if (text === 'Search') {
					button.textContent = 'వెతకండి';
				}

				if (text === 'Ask question' || text === 'Ask Question') {
					button.textContent = 'ప్రశ్న అడగండి';
				}
			}
		});
	}

	function runTextCleanup() {
		const anspress = document.querySelector('#anspress');

		if (!anspress) {
			return;
		}

		replaceTextNodeText(anspress);
		updatePlaceholders();
		updateButtons();
	}

	document.addEventListener('DOMContentLoaded', runTextCleanup);

	window.addEventListener('load', function () {
		setTimeout(runTextCleanup, 300);
	});
})();