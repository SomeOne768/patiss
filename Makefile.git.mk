#################################
### Git (symfony-template follow-up)
#################################

.PHONY: fetch-template-update merge-template-update

## Add the template remote (if missing) and fetch its updates
fetch-template-update:
	@if ! git remote | grep -q "^template$$"; then \
		git remote add template https://github.com/SomeOne768/symfony-template; \
	fi
	git fetch template

## Merge the template updates into the current branch
merge-template-update:
	git merge template/main --allow-unrelated-histories
